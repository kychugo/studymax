<div class="col-md-6 mb-3">
    <div class="card h-100 border-warning">
        <div class="card-body">
            <h5 class="card-title">3D Molecule Viewer & Quiz</h5>
            <p class="card-text">Input a chemical formula to see its structure and properties.</p>
            <input type="text" id="chem-mol" class="form-control mb-2" placeholder="e.g. C2H5OH">
            <button class="btn btn-warning" onclick="runSpecial('chem_mol', 'chem-mol', 'CHEM')">Visualize</button>
            <div id="chem_mol-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-info">
        <div class="card-body">
            <h5 class="card-title">Virtual Titration Lab</h5>
            <p class="card-text">Simulate a titration experiment to find unknown concentrations.</p>
            <input type="text" id="chem-titrate" class="form-control mb-2" placeholder="e.g. Titrate HCl with NaOH">
            <button class="btn btn-info" onclick="runSpecial('chem_titrate', 'chem-titrate', 'CHEM')">Run Lab</button>
            <div id="chem_titrate-result" class="mt-3"></div>
        </div>
    </div>
</div>
