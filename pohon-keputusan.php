<?php
/**
 * Pohon Keputusan - Interactive Tree Visualization
 * Visualisasi Decision Tree menggunakan Vis.js
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

cek_login(['admin', 'ketua_rt']);

$page = "Pohon Keputusan";

// Initialize C4.5 and build tree
$c45 = new DecisionTreeC45($conn);
$c45->loadTrainingData();
$tree = $c45->train();

// Get tree as JSON for vis.js
$tree_json = $c45->treeToJSON();

require_once('template/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-project-diagram"></i> <?php echo $page; ?>
    </h1>

    <div class="row">
        <!-- Visualization Card -->
        <div class="col-lg-9">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-sitemap"></i> Visualisasi Decision Tree C4.5
                    </h6>
                    <div>
                        <button class="btn btn-sm btn-success" onclick="exportTreePNG()">
                            <i class="fas fa-download"></i> Export PNG
                        </button>
                        <button class="btn btn-sm btn-info" onclick="resetZoom()">
                            <i class="fas fa-search-minus"></i> Reset Zoom
                        </button>
                    </div>
                </div>
                <div class="card-body" style="min-height: 600px;">
                    <div id="tree-visualization" style="width: 100%; height: 600px; border: 1px solid #ddd;"></div>
                </div>
                <div class="card-footer text-muted">
                    <small>
                        <i class="fas fa-info-circle"></i> 
                        Klik dan drag untuk menggeser, scroll untuk zoom in/out. 
                        Node biru = keputusan internal, node hijau = Layak, node merah = Tidak Layak.
                    </small>
                </div>
            </div>
        </div>

        <!-- Legend & Info -->
        <div class="col-lg-3">
            <!-- Legend Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-palette"></i> Legenda
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div style="width:20px;height:20px;background:#2196F3;margin-right:10px;border-radius:3px;"></div>
                            <span>Node Keputusan (Internal)</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <div style="width:20px;height:20px;background:#4CAF50;margin-right:10px;border-radius:10px;"></div>
                            <span>Leaf: Layak</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <div style="width:20px;height:20px;background:#F44336;margin-right:10px;border-radius:10px;"></div>
                            <span>Leaf: Tidak Layak</span>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <p class="small mb-2"><strong>Angka dalam kurung:</strong> Jumlah sampel data latih</p>
                    <p class="small mb-0"><strong>Label pada garis:</strong> Nilai atribut</p>
                </div>
            </div>

            <!-- Tree Stats -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-chart-bar"></i> Statistik Tree
                    </h6>
                </div>
                <div class="card-body">
                    <?php
                    // Calculate tree statistics
                    function getTreeStats($node, &$stats) {
                        if ($node['type'] == 'leaf') {
                            $stats['total_leaves']++;
                            if ($node['class'] == 'Layak') {
                                $stats['layak_leaves']++;
                            } else {
                                $stats['tidak_layak_leaves']++;
                            }
                            $stats['max_depth'] = max($stats['max_depth'], $node['depth']);
                        } else {
                            $stats['total_nodes']++;
                            $stats['max_depth'] = max($stats['max_depth'], $node['depth']);
                            foreach ($node['children'] as $child) {
                                getTreeStats($child, $stats);
                            }
                        }
                    }
                    
                    $stats = [
                        'total_nodes' => 0,
                        'total_leaves' => 0,
                        'layak_leaves' => 0,
                        'tidak_layak_leaves' => 0,
                        'max_depth' => 0
                    ];
                    getTreeStats($tree, $stats);
                    ?>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th>Total Nodes:</th>
                            <td><?php echo $stats['total_nodes']; ?></td>
                        </tr>
                        <tr>
                            <th>Total Leaves:</th>
                            <td><?php echo $stats['total_leaves']; ?></td>
                        </tr>
                        <tr>
                            <th class="text-success">Layak Leaves:</th>
                            <td><?php echo $stats['layak_leaves']; ?></td>
                        </tr>
                        <tr>
                            <th class="text-danger">Tidak Layak Leaves:</th>
                            <td><?php echo $stats['tidak_layak_leaves']; ?></td>
                        </tr>
                        <tr>
                            <th>Max Depth:</th>
                            <td><?php echo $stats['max_depth']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-link"></i> Aksi Terkait
                    </h6>
                </div>
                <div class="card-body">
                    <a href="proses-c45.php" class="btn btn-info btn-sm btn-block mb-2">
                        <i class="fas fa-calculator"></i> Lihat Perhitungan
                    </a>
                    <a href="rule-ifthen.php" class="btn btn-success btn-sm btn-block mb-2">
                        <i class="fas fa-code-branch"></i> Lihat Rules
                    </a>
                    <a href="hasil-keputusan.php" class="btn btn-primary btn-sm btn-block">
                        <i class="fas fa-chart-line"></i> Lihat Hasil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Vis.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vis/4.21.0/vis.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/vis/4.21.0/vis.min.css" rel="stylesheet">

<script>
// Tree data from PHP
const treeData = <?php echo $tree_json; ?>;

// Create visualization
let network;
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('tree-visualization');
    
    const data = {
        nodes: new vis.DataSet(treeData.nodes),
        edges: new vis.DataSet(treeData.edges)
    };
    
    const options = {
        layout: {
            hierarchical: {
                direction: 'UD',           // Top to bottom
                sortMethod: 'directed',
                nodeSpacing: 150,
                levelSeparation: 120,
                treeSpacing: 200
            }
        },
        physics: {
            enabled: false                // Static tree, no bouncing
        },
        nodes: {
            shape: 'box',
            margin: 10,
            widthConstraint: {
                minimum: 100,
                maximum: 200
            },
            font: {
                size: 14,
                color: 'white',
                face: 'Arial'
            },
            borderWidth: 2,
            shadow: {
                enabled: true,
                color: 'rgba(0,0,0,0.3)',
                size: 10,
                x: 3,
                y: 3
            }
        },
        edges: {
            arrows: {
                to: {
                    enabled: true,
                    scaleFactor: 0.8
                }
            },
            smooth: {
                type: 'cubicBezier',
                forceDirection: 'vertical',
                roundness: 0.4
            },
            color: {
                color: '#848484',
                highlight: '#2B7CE9'
            },
            width: 2,
            font: {
                size: 12,
                color: '#343a40',
                background: 'white',
                strokeWidth: 0,
                align: 'top'
            }
        },
        interaction: {
            dragNodes: false,
            dragView: true,
            zoomView: true,
            hover: true,
            tooltipDelay: 100
        }
    };
    
    network = new vis.Network(container, data, options);
    
    // Event listeners
    network.on('click', function(params) {
        if (params.nodes.length > 0) {
            const nodeId = params.nodes[0];
            const node = data.nodes.get(nodeId);
            console.log('Node clicked:', node);
        }
    });
    
    network.on('hoverNode', function(params) {
        container.style.cursor = 'pointer';
    });
    
    network.on('blurNode', function(params) {
        container.style.cursor = 'default';
    });
});

// Export tree as PNG
function exportTreePNG() {
    const canvas = document.querySelector('#tree-visualization canvas');
    if (canvas) {
        const link = document.createElement('a');
        link.download = 'decision-tree-c45.png';
        link.href = canvas.toDataURL();
        link.click();
    } else {
        alert('Canvas not found');
    }
}

// Reset zoom
function resetZoom() {
    if (network) {
        network.fit({
            animation: {
                duration: 1000,
                easingFunction: 'easeInOutQuad'
            }
        });
    }
}
</script>

<?php require_once('template/footer.php'); ?>
