<div class="col-md-6 mb-3">
    <div class="card h-100 border-primary">
        <div class="card-body">
            <h5 class="card-title">Virtual Lab Simulator</h5>
            <p class="card-text">Describe an experiment or set of parameters to see the expected results and theory.</p>
            <input type="text" id="phys-lab" class="form-control mb-2" placeholder="e.g. Double slit interference with green light">
            <button class="btn btn-primary" onclick="runSpecial('phys_lab', 'phys-lab', 'PHYS')">Simulate</button>
            <div id="phys_lab-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-success">
        <div class="card-body">
            <h5 class="card-title">Formula Master</h5>
            <p class="card-text">Find the right formula and see how to apply it to your problem.</p>
            <input type="text" id="phys-formula" class="form-control mb-2" placeholder="e.g. Calculate refractive index">
            <button class="btn btn-success" onclick="runSpecial('phys_formula', 'phys-formula', 'PHYS')">Analyze</button>
            <div id="phys_formula-result" class="mt-3"></div>
        </div>
    </div>
</div>
<script>
function runSpecial(feature, inputId, code) {
    const text = $('#' + inputId).val();
    if (!text) return;
    $('#' + feature + '-result').html('Processing...');
    $.post('api_special.php', { feature: feature, content: text, subject_code: code }, function(data) {
        $('#' + feature + '-result').html('<div class="alert alert-info" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}
</script>
