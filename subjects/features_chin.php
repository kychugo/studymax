<div class="col-md-6 mb-3">
    <div class="card h-100 border-primary">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-pencil-square me-2"></i>AI 寫作助手 (AI Writing Mentor)</h5>
            <p class="card-text">提交您的作文，AI 將根據 DSE 評分標準（內容、語言、結構）進行分析。</p>
            <textarea id="essay-input" class="form-control mb-2" rows="5" placeholder="在此粘貼您的作文..."></textarea>
            <button class="btn btn-primary" onclick="analyzeEssay()">開始分析</button>
            <div id="essay-result" class="mt-3"></div>
        </div>
    </div>
</div>

<div class="col-md-6 mb-3">
    <div class="card h-100 border-success">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-translate me-2"></i>文言文翻譯官 (Classical Chinese Translator)</h5>
            <p class="card-text">粘貼文言文段落，獲取逐字翻譯及修辭分析。</p>
            <textarea id="classical-input" class="form-control mb-2" rows="5" placeholder="在此粘貼文言文..."></textarea>
            <button class="btn btn-success" onclick="translateClassical()">翻譯並分析</button>
            <div id="classical-result" class="mt-3"></div>
        </div>
    </div>
</div>

<script>
function analyzeEssay() {
    const text = $('#essay-input').val();
    if (!text) return;
    $('#essay-result').html('<div class="spinner-border text-primary"></div> 分析中...');
    $.post('api_special.php', {
        feature: 'essay_mentor',
        content: text,
        subject_code: 'CHIN'
    }, function(data) {
        $('#essay-result').html('<div class="alert alert-info" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}

function translateClassical() {
    const text = $('#classical-input').val();
    if (!text) return;
    $('#classical-result').html('<div class="spinner-border text-success"></div> 處理中...');
    $.post('api_special.php', {
        feature: 'classical_translator',
        content: text,
        subject_code: 'CHIN'
    }, function(data) {
        $('#classical-result').html('<div class="alert alert-success" style="white-space: pre-wrap;">' + data.result + '</div>');
    }, 'json');
}
</script>
