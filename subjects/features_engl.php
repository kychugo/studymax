<div class="col-md-6 mb-3">
    <div class="card h-100 border-primary">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-mic me-2"></i>Oral Practice Simulator</h5>
            <p class="card-text">Type your oral response or a transcript of your practice session for feedback.</p>
            <textarea id="oral-input" class="form-control mb-2" rows="5" placeholder="Paste your response here..."></textarea>
            <button class="btn btn-primary" onclick="simulateOral()">Get Feedback</button>
            <div id="oral-result" class="mt-3"></div>
        </div>
    </div>
</div>

<div class="col-md-6 mb-3">
    <div class="card h-100 border-info">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-file-text me-2"></i>DSE Essay Analyzer</h5>
            <p class="card-text">Submit your Paper 2 essay for a detailed breakdown and vocabulary upgrade.</p>
            <textarea id="eng-essay-input" class="form-control mb-2" rows="5" placeholder="Paste your essay here..."></textarea>
            <button class="btn btn-info" onclick="analyzeEngEssay()">Analyze Essay</button>
            <div id="eng-essay-result" class="mt-3"></div>
        </div>
    </div>
</div>

<script>
function simulateOral() {
    const text = $('#oral-input').val();
    if (!text) return;
    $('#oral-result').html('Analyzing...');
    $.post('api_special.php', { feature: 'oral_simulator', content: text, subject_code: 'ENGL' }, function(data) {
        $('#oral-result').html('<div class="alert alert-primary" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}

function analyzeEngEssay() {
    const text = $('#eng-essay-input').val();
    if (!text) return;
    $('#eng-essay-result').html('Analyzing...');
    $.post('api_special.php', { feature: 'essay_analyzer', content: text, subject_code: 'ENGL' }, function(data) {
        $('#eng-essay-result').html('<div class="alert alert-info" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}
</script>
