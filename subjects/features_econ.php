<div class="col-md-6 mb-3">
    <div class="card h-100 border-success">
        <div class="card-body">
            <h5 class="card-title">Interactive Graphing Tool</h5>
            <p class="card-text">Describe a market shift to see the effect on Price and Quantity.</p>
            <input type="text" id="econ-graph" class="form-control mb-2" placeholder="e.g. Decrease in supply of oil">
            <button class="btn btn-success" onclick="runSpecial('econ_graph', 'econ-graph', 'ECON')">Shift Graph</button>
            <div id="econ_graph-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-warning">
        <div class="card-body">
            <h5 class="card-title">Economic Policy Analyst</h5>
            <p class="card-text">Input a government policy to see its impact on the economy.</p>
            <input type="text" id="econ-policy" class="form-control mb-2" placeholder="e.g. Increase in minimum wage">
            <button class="btn btn-warning" onclick="runSpecial('econ_policy', 'econ-policy', 'ECON')">Analyze Policy</button>
            <div id="econ_policy-result" class="mt-3"></div>
        </div>
    </div>
</div>
