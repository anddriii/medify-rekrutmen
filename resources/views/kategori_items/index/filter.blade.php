<form id="filter-container" onsubmit="event.preventDefault(); getData();">
    <h4>Filter</h4>
    <div class="row">
        <div class="col-6">
            <div class="form-group">
                <label>Kode</label>
                <input type="text" class="form-control" id="filter-kode">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" id="filter-nama">
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-primary mt-1 btn-get-data">Filter</button>
    <button type="button" class="btn btn-secondary mt-1" id="btn-reset-filter">Reset</button>
    <span id="loading-filter" style="display: none;">Loading...</span>
</form>
