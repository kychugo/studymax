<div class="col-md-6 mb-3">
    <div class="card h-100 border-success">
        <div class="card-body">
            <h5 class="card-title">Microscopic View Explorer</h5>
            <p class="card-text">Explain what you would see under a microscope for a given tissue or cell.</p>
            <input type="text" id="biol-micro" class="form-control mb-2" placeholder="e.g. Onion epidermal cells">
            <button class="btn btn-success" onclick="runSpecial('biol_micro', 'biol-micro', 'BIOL')">Explore</button>
            <div id="biol_micro-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-danger">
        <div class="card-body">
            <h5 class="card-title">Genetic Cross Calculator</h5>
            <p class="card-text">Input parental genotypes to see the Punnett square and offspring ratios.</p>
            <input type="text" id="biol-genetics" class="form-control mb-2" placeholder="e.g. AaBb x aabb">
            <button class="btn btn-danger" onclick="runSpecial('biol_genetics', 'biol-genetics', 'BIOL')">Calculate</button>
            <div id="biol_genetics-result" class="mt-3"></div>
        </div>
    </div>
</div>
