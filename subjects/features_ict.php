<div class="col-md-6 mb-3">
    <div class="card h-100 border-dark">
        <div class="card-body">
            <h5 class="card-title">SQL Sandbox</h5>
            <p class="card-text">Write a SQL query and the AI will explain the result and potential errors.</p>
            <textarea id="ict-sql" class="form-control mb-2" rows="3" placeholder="SELECT * FROM students WHERE grade > 90"></textarea>
            <button class="btn btn-dark" onclick="runSpecial('ict_sql', 'ict-sql', 'ICT')">Run Query</button>
            <div id="ict_sql-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-primary">
        <div class="card-body">
            <h5 class="card-title">Algorithm Visualizer</h5>
            <p class="card-text">Explain how a specific algorithm works step-by-step.</p>
            <input type="text" id="ict-algo" class="form-control mb-2" placeholder="e.g. Bubble Sort">
            <button class="btn btn-primary" onclick="runSpecial('ict_algo', 'ict-algo', 'ICT')">Visualize</button>
            <div id="ict_algo-result" class="mt-3"></div>
        </div>
    </div>
</div>
