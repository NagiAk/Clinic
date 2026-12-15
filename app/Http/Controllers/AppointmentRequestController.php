<?php

namespace App\Http\Controllers;

use App\Mail\rdvMail;
use App\Mail\RequestDeclinedMail;
use App\Models\AppointmentRequest;
use App\Models\Patient;
use App\Models\Rdvs;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/** Admin inbox for appointment requests sent from the public form. */
class AppointmentRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', AppointmentRequest::PENDING);
        if (!in_array($status, [AppointmentRequest::PENDING, AppointmentRequest::ACCEPTED, AppointmentRequest::DECLINED, 'all'], true)) {
            $status = AppointmentRequest::PENDING;
        }

        $requests = AppointmentRequest::with(['specialite', 'rdv.schedule', 'rdv.medecin.user'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('cin', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term));
            })
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->orderBy($status === AppointmentRequest::PENDING ? 'preferred_date' : 'updated_at', $status === AppointmentRequest::PENDING ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        $counts = AppointmentRequest::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.requests.index', compact('requests', 'status', 'counts'));
    }

    public function show(AppointmentRequest $appointmentRequest)
    {
        $appointmentRequest->load(['specialite', 'rdv.schedule', 'rdv.medecin.user', 'handler']);
        $slots = $appointmentRequest->isPending() ? $appointmentRequest->availableSlots() : collect();
        $existingPatient = Patient::where('cin', $appointmentRequest->cin)->first();

        return view('admin.requests.show', [
            'req' => $appointmentRequest,
            'slots' => $slots,
            'slotsByDay' => $slots->groupBy(fn ($s) => Carbon::parse($s->date)->toDateString()),
            'existingPatient' => $existingPatient,
        ]);
    }

    public function accept(Request $request, AppointmentRequest $appointmentRequest)
    {
        if (!$appointmentRequest->isPending()) {
            return redirect()->route('requests.show', $appointmentRequest)->with('error', 'Cette demande a déjà été traitée.');
        }

        $validated = $request->validate([
            'schedule_id' => [
                'required',
                Rule::exists('schedules', 'id')->where('status', 'available'),
            ],
        ], [
            'schedule_id.required' => 'Choisissez un créneau.',
            'schedule_id.exists' => "Ce créneau n'est plus disponible.",
        ]);

        $result = DB::transaction(function () use ($appointmentRequest, $validated) {
            $schedule = Schedule::with('medecin.user')->whereKey($validated['schedule_id'])->lockForUpdate()->first();

            if ($schedule->status !== 'available') {
                return "Ce créneau vient d'être réservé. Choisissez-en un autre.";
            }
            if ($schedule->medecin->specialites_id != $appointmentRequest->specialite_id) {
                return "Ce créneau n'appartient pas à un médecin de la spécialité demandée.";
            }

            [$prenom, $nom] = $appointmentRequest->nameParts();
            $patient = Patient::where('cin', $appointmentRequest->cin)->first();
            if (!$patient) {
                $patient = new Patient();
                $patient->cin = $appointmentRequest->cin;
                $patient->prenom = $prenom;
                $patient->nom = $nom;
                $patient->email = $appointmentRequest->email;
                $patient->phone = preg_replace('/\D/', '', $appointmentRequest->phone);
                $patient->save();
            }

            $rdv = Rdvs::create([
                'patient_id' => $patient->id,
                'medecin_id' => $schedule->medecin_id,
                'schedule_id' => $schedule->id,
                'etat_de_rdv' => 'encour',
            ]);
            $schedule->update(['status' => 'booked']);

            $appointmentRequest->update([
                'status' => AppointmentRequest::ACCEPTED,
                'rdv_id' => $rdv->id,
                'handled_by' => Auth::id(),
                'handled_at' => now(),
            ]);

            return $schedule;
        });

        if (is_string($result)) {
            return back()->with('error', $result);
        }

        $this->sendSafely($appointmentRequest->email, new rdvMail(
            $appointmentRequest->name,
            Carbon::parse($result->date)->locale('fr')->isoFormat('dddd D MMMM YYYY'),
            substr($result->time, 0, 5),
            $result->medecin->user->name ?? '',
            $appointmentRequest->specialite->nom ?? '',
        ));

        return redirect()->route('requests.index')->with('success', "Rendez-vous confirmé pour {$appointmentRequest->name}. Un e-mail de confirmation a été envoyé.");
    }

    public function decline(Request $request, AppointmentRequest $appointmentRequest)
    {
        if (!$appointmentRequest->isPending()) {
            return redirect()->route('requests.show', $appointmentRequest)->with('error', 'Cette demande a déjà été traitée.');
        }

        $validated = $request->validate(['decline_reason' => ['nullable', 'string', 'max:255']]);

        $appointmentRequest->update([
            'status' => AppointmentRequest::DECLINED,
            'decline_reason' => $validated['decline_reason'] ?? null,
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        $this->sendSafely($appointmentRequest->email, new RequestDeclinedMail($appointmentRequest));

        return redirect()->route('requests.index')->with('success', "La demande de {$appointmentRequest->name} a été refusée. Le patient a été prévenu par e-mail.");
    }

    /** The booking is already saved; a mail failure should not undo it. */
    private function sendSafely(string $to, $mailable): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            report($e);
            session()->flash('warning', "L'e-mail au patient n'a pas pu être envoyé. Contactez-le par téléphone.");
        }
    }
}
