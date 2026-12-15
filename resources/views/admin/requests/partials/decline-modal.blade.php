<div class="modal fade" id="declineModal" tabindex="-1" aria-labelledby="declineModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" id="declineForm" action="">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="declineModalTitle">Refuser la demande</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Le patient <strong data-name></strong> sera prévenu par e-mail.</p>
                <div class="form-group mb-0">
                    <label for="decline_reason">Motif (facultatif, inclus dans l'e-mail)</label>
                    <textarea class="form-control" id="decline_reason" name="decline_reason" rows="3" maxlength="255" placeholder="Ex. Aucun créneau disponible à cette date, merci de proposer une autre date."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Refuser la demande</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    jQuery('#declineModal').on('show.bs.modal', function (e) {
        var trigger = jQuery(e.relatedTarget);
        jQuery('#declineForm').attr('action', trigger.data('action'));
        jQuery(this).find('[data-name]').text(trigger.data('name'));
    });
</script>
@endpush
