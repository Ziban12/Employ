<div class="modal fade" id="editcasting" tabindex="-1" role="dialog" aria-labelledby="editcastingLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="POST" action="module/casting/action/ac.edit.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="editcastingLabel">Edit Casting</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editAreaCode" name="AreaCode">
                    <div class="row">
                        <!-- Data Readonly -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editProcessCode">Process Code</label>
                                <input type="text" class="form-control" id="editProcessCode" name="ProcessCode" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editSubProcessCode">Sub Process Code</label>
                                <input type="text" class="form-control" id="editSubProcessCode" name="SubProcessCode" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editProductCode">Product Code</label>
                                <input type="text" class="form-control" id="editProductCode" name="ProductCode" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editSTOCode">STO Code</label>
                                <input type="text" class="form-control" id="editSTOCode" name="STOCode" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editCastingSTOCode">Casting STO Code</label>
                                <input type="text" class="form-control" id="editCastingSTOCode" name="CastingSTOCode" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editPartNumber">Part Number</label>
                                <input type="text" class="form-control" id="editPartNumber" name="PartNumber" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editPartName">Part Name</label>
                                <input type="text" class="form-control" id="editPartName" name="PartName" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editAliasName">Alias Name</label>
                                <input type="text" class="form-control" id="editAliasName" name="AliasName" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editMaterialType">Material Type</label>
                                <input type="text" class="form-control" id="editMaterialType" name="MaterialType" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editMaterialGrade">Material Grade</label>
                                <input type="text" class="form-control" id="editMaterialGrade" name="MaterialGrade" readonly>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Data yang dapat diinput -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="editCycleTime">Cycle Time</label>
                                <input type="number" class="form-control" id="editCycleTime" name="CycleTime">
                            </div>
                            <div class="form-group">
                                <label for="editCavity">Cavity</label>
                                <input type="number" class="form-control" id="editCavity" name="Cavity">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="editMold">Mold</label>
                                <input type="number" class="form-control" id="editMold" name="Mold">
                            </div>
                            <div class="form-group">
                                <label for="editMoldPerLadle">Mold Per Ladle</label>
                                <input type="number" class="form-control" id="editMoldPerLadle" name="MoldPerLadle">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="editPouringTimePerLaddle">Pouring Time (Sec)</label>
                                <input type="number" class="form-control" id="editPouringTimePerLaddle" name="PouringTimePerLaddleSecond">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="editTotalLaddle">Total Laddle</label>
                                <input type="number" class="form-control" id="editTotalLaddle" name="TotalLaddle">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="editTonasse">Tonasse</label>
                                <input type="number" class="form-control" id="editTonasse" name="Tonasse" step="0.0001" placeholder="Optional">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="editChargingTimePlan">Charging Time Plan</label>
                                <input type="number" class="form-control" id="editChargingTimePlan" name="ChargingTimePlan">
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
