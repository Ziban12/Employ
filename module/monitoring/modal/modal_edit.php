<div class="modal fade" id="editMonitoring" tabindex="-1" role="dialog" aria-labelledby="editMonitoringLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="POST" action="module/monitoring/action/ac_edit.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMonitoringLabel">Edit Monitoring</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <input type="hidden" id="editIdCustomer" name="id_cutomer">

                    <div class="row">
                        <div class="col-md-4">
                        <div class="form-group">
    <label for="editConnected">Connected</label>
    <div>
        <label class="radio-inline">
            <input type="radio" name="Connected" id="editConnectedNo" value="0"> No
        </label>
        <label class="radio-inline">
            <input type="radio" name="Connected" id="editConnectedYes" value="1"> Yes
        </label>
    </div>
</div>

<div class="form-group">
    <label for="editContacted2">Contacted</label>
    <div>
        <label class="radio-inline">
            <input type="radio" name="Contacted" id="editContactedNo" value="0"> No
        </label>
        <label class="radio-inline">
            <input type="radio" name="Contacted" id="editContactedYes" value="1"> Yes
        </label>
    </div>
</div>

    <div class="form-group">
        <label for="editBookingOnCall">Booking On Call</label>
        <div>
            <label class="radio-inline">
                <input type="radio" name="BookingOnCall" id="editBookingOnCallNo" value="0"> No
            </label>
            <label class="radio-inline">
                <input type="radio" name="BookingOnCall" id="editBookingOnCallYes" value="1"> Yes
            </label>
        </div>
    </div>
</div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
