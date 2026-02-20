<div class="col-md-6 mb-3">
    <div class="card h-100 border-success">
        <div class="card-body">
            <h5 class="card-title">Map-Reading Expert</h5>
            <p class="card-text">Ask for help with grid references, bearing, or map symbols.</p>
            <input type="text" id="geog-map" class="form-control mb-2" placeholder="How to calculate bearing?">
            <button class="btn btn-success" onclick="runSpecial('geog_map', 'geog-map', 'GEOG')">Get Help</button>
            <div id="geog_map-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-warning">
        <div class="card-body">
            <h5 class="card-title">Case Study Flashcards</h5>
            <p class="card-text">Generate summary flashcards for a specific DSE geography case study.</p>
            <input type="text" id="geog-case" class="form-control mb-2" placeholder="e.g. Three Gorges Dam">
            <button class="btn btn-warning" onclick="runSpecial('geog_case', 'geog-case', 'GEOG')">Generate</button>
            <div id="geog_case-result" class="mt-3"></div>
        </div>
    </div>
</div>
