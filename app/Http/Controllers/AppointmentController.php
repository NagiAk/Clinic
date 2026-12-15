<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentRequest;
use App\Models\AppointmentRequest as AppointmentRequestModel;
use App\Models\Specialites;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function form()
    {
        $specialites = Specialites::all();
        return view('form.form',compact('specialites'));
    }

    public function sendAppointmentRequest(Request $request)
    {
        $cinPattern = '/^[A-Za-z](?=.{7}$)\d{7}|[A-Za-z]{2}(?=.{6}$)\d{6}$/';
        $phonePattern = '/^\d{10}$/';

        $validatedData = $request->validate([
            'name' => 'required|string|max:120',
            'cin' => ['required', 'string', 'regex:' . $cinPattern],
            'email' => 'required|email|max:190',
            'phone' => ['required', 'string', 'regex:' . $phonePattern],
            'specialite' => 'required|exists:specialites,id',
            'availability' => 'required|date|after:today',
        ], [
            'cin.regex' => 'Le CIN doit suivre le format spécifié.',
            'phone.regex' => 'Le numéro de téléphone doit comporter 10 chiffres.',
            'availability.after' => "La date de rendez-vous doit être postérieure à la date d'aujourd'hui.",
        ]);
        
        $appointmentRequest = AppointmentRequestModel::create([
            'name' => $validatedData['name'],
            'cin' => strtoupper($validatedData['cin']),
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'specialite_id' => $validatedData['specialite'],
            'preferred_date' => $validatedData['availability'],
        ]);

        // Alert the clinic; the request itself is already safe in the database.
        try {
            Mail::to(config('clinic.appointments_email'))->send(new AppointmentRequest($appointmentRequest));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', 'Votre demande de rendez-vous a été envoyée avec succès!');
    }
}
