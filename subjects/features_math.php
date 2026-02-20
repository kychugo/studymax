<div class="col-md-6 mb-3">
    <div class="card h-100 border-danger">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-calculator me-2"></i>Step-by-Step Solver</h5>
            <p class="card-text">Input a math problem and see a detailed explanation of the solution.</p>
            <input type="text" id="math-input" class="form-control mb-2" placeholder="e.g. Solve 2x^2 + 5x - 3 = 0">
            <button class="btn btn-danger" onclick="solveMath()">Solve Problem</button>
            <div id="math-result" class="mt-3"></div>
        </div>
    </div>
</div>

<div class="col-md-6 mb-3">
    <div class="card h-100 border-secondary">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-file-earmark-pdf me-2"></i>Mock Paper Generator</h5>
            <p class="card-text">Generate a custom set of practice questions for a specific topic.</p>
            <input type="text" id="mock-topic" class="form-control mb-2" placeholder="e.g. Trigonometry">
            <button class="btn btn-secondary" onclick="generateMock()">Generate Paper</button>
            <div id="mock-result" class="mt-3"></div>
        </div>
    </div>
</div>

<script>
function solveMath() {
    const text = $('#math-input').val();
    if (!text) return;
    $('#math-result').html('Solving...');
    $.post('api_special.php', { feature: 'math_solver', content: text, subject_code: 'MATH' }, function(data) {
        $('#math-result').html('<div class="alert alert-danger" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}

function generateMock() {
    const text = $('#mock-topic').val();
    if (!text) return;
    $('#mock-result').html('Generating...');
    $.post('api_special.php', { feature: 'math_mock', content: text, subject_code: 'MATH' }, function(data) {
        $('#mock-result').html('<div class="alert alert-secondary" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}
</script>
