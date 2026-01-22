<?php
/**
 * Rule IF-THEN - Display Generated Rules
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

cek_login(['admin', 'ketua_rt']);

$page = "Rule IF-THEN";

// Generate rules
$c45 = new DecisionTreeC45($conn);
$c45->loadTrainingData();
$rules = $c45->generateRules();

// Get rules from database
$db_rules = db_query($conn, "SELECT * FROM rules ORDER BY support DESC");
$rules_list = $db_rules ? $db_rules->fetch_all(MYSQLI_ASSOC) : [];

require_once('template/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-code-branch"></i> <?php echo $page; ?>
        </h1>
        <button class="btn btn-primary" onclick="exportRulesTXT()">
            <i class="fas fa-download"></i> Export TXT
        </button>
    </div>

    <div class="alert alert-info">
        <h5><i class="fas fa-info-circle"></i> Tentang Rule IF-THEN</h5>
        <p>Rule-rule berikut di-generate otomatis dari Decision Tree C4.5. 
           Setiap rule merepresentasikan path dari root ke leaf pada tree.</p>
        <p class="mb-0"><strong>Format:</strong> IF [kondisi1] AND [kondisi2] ... THEN [keputusan]</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary shadow">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Rules</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($rules_list); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success shadow">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Rules → Layak</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?php echo count(array_filter($rules_list, fn($r) => $r['conclusion'] == 'Layak')); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-danger shadow">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Rules → Tidak Layak</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?php echo count(array_filter($rules_list, fn($r) => $r['conclusion'] == 'Tidak Layak')); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Rules</h6>
        </div>
        <div class="card-body" id="rulesContent">
            <?php if (empty($rules_list)): ?>
                <div class="alert alert-warning">
                    Belum ada rules. Silakan <a href="data-latih.php">proses model C4.5</a> terlebih dahulu.
                </div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($rules_list as $index => $rule): ?>
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">
                                    <span class="badge badge-secondary">Rule #<?php echo $index + 1; ?></span>
                                    <span class="badge badge-<?php echo $rule['conclusion']=='Layak' ? 'success' : 'danger'; ?>">
                                        <?php echo $rule['conclusion']; ?>
                                    </span>
                                </h6>
                                <small>
                                    <span class="badge badge-info">Support: <?php echo $rule['support']; ?></span>
                                    <span class="badge badge-primary">Confidence: <?php echo number_format($rule['confidence'], 1); ?>%</span>
                                </small>
                            </div>
                            <p class="mb-1"><code><?php echo htmlspecialchars($rule['rule_text']); ?></code></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function exportRulesTXT() {
    const rules = <?php echo json_encode($rules_list); ?>;
    let content = "=".repeat(80) + "\n";
    content += "DECISION TREE C4.5 - IF-THEN RULES\n";
    content += "Sistem Bantuan Sosial Warga\n";
    content += "Generated: " + new Date().toLocaleString() + "\n";
    content += "=".repeat(80) + "\n\n";
    content += "Total Rules: " + rules.length + "\n\n";
    content += "=".repeat(80) + "\n\n";
    
    rules.forEach((rule, index) => {
        content += "RULE #" + (index + 1) + "\n";
        content += "-".repeat(80) + "\n";
        content += rule.rule_text + "\n\n";
        content += "Support: " + rule.support + " samples\n";
        content += "Confidence: " + parseFloat(rule.confidence).toFixed(2) + "%\n";
        content += "Conclusion: " + rule.conclusion + "\n\n";
        content += "=".repeat(80) + "\n\n";
    });
    
    const blob = new Blob([content], {type: 'text/plain'});
    const link = document.createElement('a');
    link.download = 'decision-tree-rules.txt';
    link.href = URL.createObjectURL(blob);
    link.click();
}
</script>

<?php require_once('template/footer.php'); ?>
