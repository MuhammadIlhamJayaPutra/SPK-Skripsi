<?php
/**
 * Decision Tree C4.5 Algorithm Implementation
 * 
 * Class untuk membangun decision tree menggunakan algoritma C4.5
 * Features:
 * - Entropy & Information Gain calculation
 * - Gain Ratio untuk handle bias
 * - Recursive tree building
 * - Auto-classification
 * - Rule generation (IF-THEN)
 * - Tree persistence ke database
 * 
 * @author AI Engineer
 * @date 2026-01-06
 * @version 1.0
 */

class DecisionTreeC45 {
    /**
     * Database connection
     * @var mysqli
     */
    private $conn;
    
    /**
     * Training data array
     * @var array
     */
    private $training_data;
    
    /**
     * Atribut/features untuk classification
     * @var array
     */
    private $attributes;
    
    /**
     * Target attribute (class label)
     * @var string
     */
    private $target_attribute;
    
    /**
     * Decision tree structure
     * @var array
     */
    private $tree;
    
    /**
     * Constructor
     * 
     * @param mysqli $db_connection Database connection object
     */
    public function __construct($db_connection) {
        $this->conn = $db_connection;
        $this->target_attribute = 'keputusan';
        $this->attributes = [
            'penghasilan',
            'jumlah_tanggungan',
            'status_pekerjaan',
            'kondisi_rumah',
            'kepemilikan_aset'  // NEW: Added asset ownership criteria
        ];
        $this->training_data = [];
        $this->tree = null;
    }
    
    // ========================================================================
    // DATA LOADING
    // ========================================================================
    
    /**
     * Load training data dari database
     * 
     * @return array Training data
     */
    public function loadTrainingData() {
        $result = db_query($this->conn, "SELECT * FROM data_latih");
        
        if ($result) {
            $this->training_data = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $this->training_data = [];
        }
        
        return $this->training_data;
    }
    
    /**
     * Get training data (load if not loaded)
     * 
     * @return array
     */
    public function getTrainingData() {
        if (empty($this->training_data)) {
            $this->loadTrainingData();
        }
        return $this->training_data;
    }
    
    // ========================================================================
    // CORE C4.5 CALCULATIONS
    // ========================================================================
    
    /**
     * Hitung Entropy menggunakan formula Shannon
     * 
     * Formula: Entropy(S) = -Σ(p_i * log2(p_i))
     * 
     * @param array $data Dataset untuk dihitung entropy-nya
     * @return float Entropy value
     */
    public function calculateEntropy($data) {
        $total = count($data);
        if ($total == 0) return 0;
        
        // Count occurrences per class
        $class_counts = [];
        foreach ($data as $row) {
            $class = $row[$this->target_attribute];
            $class_counts[$class] = ($class_counts[$class] ?? 0) + 1;
        }
        
        // Calculate entropy
        $entropy = 0;
        foreach ($class_counts as $count) {
            $probability = $count / $total;
            if ($probability > 0) {
                $entropy -= $probability * log($probability, 2);
            }
        }
        
        return $entropy;
    }
    
    /**
     * Hitung Information Gain untuk atribut tertentu
     * 
     * Formula: Gain(S,A) = Entropy(S) - Σ((|S_v|/|S|) * Entropy(S_v))
     * 
     * @param array $data Dataset
     * @param string $attribute Atribut yang dievaluasi
     * @return float Information Gain value
     */
    public function calculateInformationGain($data, $attribute) {
        $total = count($data);
        $entropy_total = $this->calculateEntropy($data);
        
        // Group data by attribute values
        $grouped = [];
        foreach ($data as $row) {
            $value = $row[$attribute];
            $grouped[$value][] = $row;
        }
        
        // Calculate weighted entropy
        $weighted_entropy = 0;
        foreach ($grouped as $subset) {
            $weight = count($subset) / $total;
            $weighted_entropy += $weight * $this->calculateEntropy($subset);
        }
        
        return $entropy_total - $weighted_entropy;
    }
    
    /**
     * Hitung Split Information
     * 
     * Formula: SplitInfo(S,A) = -Σ((|S_v|/|S|) * log2(|S_v|/|S|))
     * 
     * @param array $data Dataset
     * @param string $attribute Atribut yang dievaluasi
     * @return float Split Information value
     */
    public function calculateSplitInfo($data, $attribute) {
        $total = count($data);
        
        // Group data by attribute values
        $grouped = [];
        foreach ($data as $row) {
            $value = $row[$attribute];
            $grouped[$value][] = $row;
        }
        
        // Calculate split info
        $split_info = 0;
        foreach ($grouped as $subset) {
            $probability = count($subset) / $total;
            if ($probability > 0) {
                $split_info -= $probability * log($probability, 2);
            }
        }
        
        return $split_info;
    }
    
    /**
     * Hitung Gain Ratio (Information Gain dibagi Split Info)
     * 
     * Formula: GainRatio(S,A) = Gain(S,A) / SplitInfo(S,A)
     * 
     * @param array $data Dataset
     * @param string $attribute Atribut yang dievaluasi
     * @return float Gain Ratio value
     */
    public function calculateGainRatio($data, $attribute) {
        $gain = $this->calculateInformationGain($data, $attribute);
        $split_info = $this->calculateSplitInfo($data, $attribute);
        
        // Avoid division by zero
        if ($split_info == 0) return 0;
        
        return $gain / $split_info;
    }
    
    // ========================================================================
    // TREE BUILDING
   // ========================================================================
    
    /**
     * Pilih atribut terbaik berdasarkan Gain Ratio tertinggi
     * 
     * @param array $data Dataset
     * @param array $available_attributes Atribut yang masih tersedia
     * @return array ['attribute' => string, 'calculations' => array]
     */
    public function selectBestAttribute($data, $available_attributes) {
        $best_attribute = null;
        $best_gain_ratio = -1;
        $calculations = [];
        
        foreach ($available_attributes as $attribute) {
            $entropy = $this->calculateEntropy($data);
            $gain = $this->calculateInformationGain($data, $attribute);
            $split_info = $this->calculateSplitInfo($data, $attribute);
            $gain_ratio = $this->calculateGainRatio($data, $attribute);
            
            $calculations[$attribute] = [
                'entropy' => $entropy,
                'information_gain' => $gain,
                'split_info' => $split_info,
                'gain_ratio' => $gain_ratio
            ];
            
            // Select attribute dengan Gain Ratio tertinggi
            if ($gain_ratio > $best_gain_ratio) {
                $best_gain_ratio = $gain_ratio;
                $best_attribute = $attribute;
            }
        }
        
        return [
            'attribute' => $best_attribute,
            'calculations' => $calculations,
            'best_gain_ratio' => $best_gain_ratio
        ];
    }
    
    /**
     * Bangun Decision Tree secara rekursif menggunakan ID3/C4.5
     * 
     * @param array $data Dataset untuk node ini
     * @param array $available_attributes Atribut yang masih bisa digunakan
     * @param string|null $parent_node_id Parent node ID (untuk database)
     * @param string|null $branch_value Nilai atribut dari parent (edge label)
     * @param int $depth Current depth (untuk debugging)
     * @param int $iteration Current iteration (untuk logging)
     * @return array Node structure
     */
    public function buildTree($data, $available_attributes, $parent_node_id = null, $branch_value = null, $depth = 0, $iteration = 0) {
        // BASE CASE 1: Semua data memiliki kelas yang sama
        $classes = array_unique(array_column($data, $this->target_attribute));
        if (count($classes) == 1) {
            return [
                'type' => 'leaf',
                'class' => $classes[0],
                'samples' => count($data),
                'depth' => $depth
            ];
        }
        
        // BASE CASE 2: Tidak ada atribut tersisa
        if (empty($available_attributes)) {
            // Return majority class
            $class_counts = array_count_values(array_column($data, $this->target_attribute));
            arsort($class_counts);
            return [
                'type' => 'leaf',
                'class' => key($class_counts),
                'samples' => count($data),
                'depth' => $depth
            ];
        }
        
        // BASE CASE 3: No data (edge case)
        if (empty($data)) {
            return [
                'type' => 'leaf',
                'class' => 'Tidak Layak', // Default
                'samples' => 0,
                'depth' => $depth
            ];
        }
        
        // RECURSIVE CASE: Pilih atribut terbaik dan split
        $selection = $this->selectBestAttribute($data, $available_attributes);
        $best_attribute = $selection['attribute'];
        
        // Log calculations ke database
        $this->logCalculations($iteration, $best_attribute, $selection['calculations']);
        
        // Create node
        $node = [
            'type' => 'node',
            'attribute' => $best_attribute,
            'samples' => count($data),
            'children' => [],
            'calculations' => $selection['calculations'],
            'depth' => $depth,
            'iteration' => $iteration
        ];
        
        // Group data by best attribute values
        $grouped = [];
        foreach ($data as $row) {
            $value = $row[$best_attribute];
            $grouped[$value][] = $row;
        }
        
        // Rekursi untuk setiap nilai atribut
        $remaining_attributes = array_diff($available_attributes, [$best_attribute]);
        foreach ($grouped as $value => $subset) {
            $node['children'][$value] = $this->buildTree(
                $subset,
                $remaining_attributes,
                $best_attribute,
                $value,
                $depth + 1,
                $iteration + 1
            );
        }
        
        return $node;
    }
    
    /**
     * Log perhitungan ke database untuk debugging
     * 
     * @param int $iteration Iteration number
     * @param string $selected_attr Atribut yang dipilih
     * @param array $calculations Calculation results
     */
    private function logCalculations($iteration, $selected_attr, $calculations) {
        foreach ($calculations as $attr => $calc) {
            $is_selected = ($attr == $selected_attr) ? 1 : 0;
            
            db_execute($this->conn,
                "INSERT INTO calculation_log 
                (iteration, atribut, entropy, information_gain, split_info, gain_ratio, selected_as_node) 
                VALUES (?, ?, ?, ?, ?, ?, ?)",
                [
                    $iteration,
                    $attr,
                    $calc['entropy'],
                    $calc['information_gain'],
                    $calc['split_info'],
                    $calc['gain_ratio'],
                    $is_selected
                ],
                'isddddi'
            );
        }
    }
    
    // ========================================================================
    // MODEL TRAINING
    // ========================================================================
    
    /**
     * Train model (build decision tree dari training data)
     * 
     * @return array Decision tree structure
     */
    public function train() {
        // Load training data jika belum
        if (empty($this->training_data)) {
            $this->loadTrainingData();
        }
        
        // Clear old calculation logs
        db_execute($this->conn, "TRUNCATE TABLE calculation_log");
        
        // Build tree
        $this->tree = $this->buildTree($this->training_data, $this->attributes, null, null, 0, 1);
        
        // Save tree to database
        $this->saveTreeToDatabase();
        
        return $this->tree;
    }
    
    // ========================================================================
    // CLASSIFICATION
    // ========================================================================
    
    /**
     * Klasifikasi data baru menggunakan trained tree
     * 
     * @param array $data_point Data untuk diklasifikasi (associative array)
     * @return array ['class' => string, 'path' => array, 'confidence' => float, 'rule' => string]
     */
    public function classify($data_point) {
        if ($this->tree === null) {
            // Load tree from database
            $this->loadTreeFromDatabase();
        }
        
        return $this->traverseTree($this->tree, $data_point);
    }
    
    /**
     * Traverse tree untuk klasifikasi
     * 
     * @param array $node Current node
     * @param array $data_point Data point
     * @param array $path Path yang dilalui
     * @return array Classification result
     */
    private function traverseTree($node, $data_point, $path = []) {
        // Leaf node - return classification
        if ($node['type'] == 'leaf') {
            $confidence = $this->calculateConfidence($node);
            $rule = $this->pathToRule($path, $node['class']);
            
            return [
                'class' => $node['class'],
                'path' => $path,
                'confidence' => $confidence,
                'rule' => $rule
            ];
        }
        
        // Internal node - continue traversal
        $attribute = $node['attribute'];
        $value = $data_point[$attribute];
        
        // Add to path
        $path[] = "$attribute = '$value'";
        
        // Check if child exists for this value
        if (isset($node['children'][$value])) {
            return $this->traverseTree($node['children'][$value], $data_point, $path);
        }
        
        // Value tidak ada di training data - pilih child dengan samples terbanyak
        $max_samples = 0;
        $default_child = null;
        foreach ($node['children'] as $child) {
            if ($child['samples'] > $max_samples) {
                $max_samples = $child['samples'];
                $default_child = $child;
            }
        }
        
        if ($default_child !== null) {
            return $this->traverseTree($default_child, $data_point, $path);
        }
        
        // Fallback - return majority class from training data
        $class_counts = array_count_values(array_column($this->training_data, $this->target_attribute));
        arsort($class_counts);
        
        return [
            'class' => key($class_counts),
            'path' => $path,
            'confidence' => 50.0,
            'rule' => 'Default (tidak ada path yang cocok)'
        ];
    }
    
    /**
     * Convert path array menjadi IF-THEN rule string
     * 
     * @param array $path Path conditions
     * @param string $conclusion Result class
     * @return string Rule text
     */
    private function pathToRule($path, $conclusion) {
        if (empty($path)) {
            return "THEN Keputusan = '$conclusion'";
        }
        
        return "IF " . implode(" AND ", $path) . " THEN Keputusan = '$conclusion'";
    }
    
    // ========================================================================
    // RULE GENERATION
    // ========================================================================
    
    /**
     * Generate semua IF-THEN rules dari decision tree
     * 
     * @return array Array of rules
     */
    public function generateRules() {
        if ($this->tree === null) {
            return [];
        }
        
        $rules = [];
        $this->extractRules($this->tree, [], $rules);
        
        // Save to database
        $this->saveRulesToDatabase($rules);
        
        return $rules;
    }
    
    /**
     * Extract rules dari tree secara rekursif
     * 
     * @param array $node Current node
     * @param array $conditions Current conditions
     * @param array &$rules Rules array (by reference)
     */
    private function extractRules($node, $conditions, &$rules) {
        if ($node['type'] == 'leaf') {
            // Leaf node - create rule
            $rule_text = empty($conditions) 
                ? "THEN Keputusan = '" . $node['class'] . "'"
                : "IF " . implode(" AND ", $conditions) . " THEN Keputusan = '" . $node['class'] . "'";
            
            $rules[] = [
                'conditions' => $conditions,
                'conclusion' => $node['class'],
                'rule_text' => $rule_text,
                'support' => $node['samples']
            ];
            return;
        }
        
        // Internal node - recurse to children
        foreach ($node['children'] as $value => $child) {
            $new_conditions = $conditions;
            $new_conditions[] = $node['attribute'] . " = '" . $value . "'";
            $this->extractRules($child, $new_conditions, $rules);
        }
    }
    
    // ========================================================================
    // DATABASE PERSISTENCE
    // ========================================================================
    
    /**
     * Simpan decision tree ke database
     */
    private function saveTreeToDatabase() {
        // Clear existing tree
        db_execute($this->conn, "TRUNCATE TABLE decision_tree_model");
        
        // Save new tree
        $this->saveNodeToDatabase($this->tree, null, null, 'root');
    }
    
    /**
     * Simpan node ke database secara rekursif
     * 
     * @param array $node Node structure
     * @param string|null $parent_id Parent node ID
     * @param string|null $branch_value Branch value
     * @param string $node_id Node ID
     */
    private function saveNodeToDatabase($node, $parent_id, $branch_value, $node_id = 'root') {
        $is_leaf = ($node['type'] == 'leaf') ? 1 : 0;
        $attribute = $is_leaf ? null : $node['attribute'];
        $decision = $is_leaf ? $node['class'] : null;
        $confidence = $is_leaf ? $this->calculateConfidence($node) : null;
        $samples = $node['samples'];
        
        db_execute($this->conn,
            "INSERT INTO decision_tree_model 
            (node_id, parent_node_id, atribut, nilai_atribut, is_leaf, keputusan, confidence, samples) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$node_id, $parent_id, $attribute, $branch_value, $is_leaf, $decision, $confidence, $samples],
            'ssssissi'
        );
        
        // Recurse for children
        if (!$is_leaf) {
            foreach ($node['children'] as $value => $child) {
                $child_id = $node_id . '_' . preg_replace('/[^a-zA-Z0-9]/', '', $value);
                $this->saveNodeToDatabase($child, $node_id, $value, $child_id);
            }
        }
    }
    
    /**
     * Load decision tree dari database
     */
    private function loadTreeFromDatabase() {
        // Implementation for loading tree from DB
        // For now, rebuild from training data if needed
        if (empty($this->training_data)) {
            $this->loadTrainingData();
        }
        $this->train();
    }
    
    /**
     * Simpan rules ke database
     * 
     * @param array $rules Array of rules
     */
    private function saveRulesToDatabase($rules) {
        // Clear existing rules
        db_execute($this->conn, "TRUNCATE TABLE rules");
        
        // Save new rules
        foreach ($rules as $rule) {
            $conditions_json = json_encode($rule['conditions']);
            $confidence = round(($rule['support'] / count($this->training_data)) * 100, 2);
            
            db_execute($this->conn,
                "INSERT INTO rules (rule_text, conditions, conclusion, support, confidence) 
                 VALUES (?, ?, ?, ?, ?)",
                [
                    $rule['rule_text'],
                    $conditions_json,
                    $rule['conclusion'],
                    $rule['support'],
                    $confidence
                ],
                'sssid'
            );
        }
    }
    
    // ========================================================================
    // UTILITY FUNCTIONS
    // ========================================================================
    
    /**
     * Hitung confidence untuk node (simplified)
     * 
     * @param array $node Node structure
     * @return float Confidence percentage
     */
    private function calculateConfidence($node) {
        if (empty($this->training_data)) {
            return 0;
        }
        
        return round(($node['samples'] / count($this->training_data)) * 100, 2);
    }
    
    /**
     * Get tree structure (untuk display/debugging)
     * 
     * @return array|null Tree structure
     */
    public function getTree() {
        return $this->tree;
    }
    
    /**
     * Convert tree to JSON untuk visualisasi
     * 
     * @return string JSON string
     */
    public function treeToJSON() {
        if ($this->tree === null) {
            return json_encode(['nodes' => [], 'edges' => []]);
        }
        
        $vis_data = $this->convertNodeToVis($this->tree, 'root');
        return json_encode($vis_data);
    }
    
    /**
     * Convert node ke format vis.js
     * 
     * @param array $node Node structure
     * @param string $id Node ID
     * @return array ['nodes' => array, 'edges' => array]
     */
    private function convertNodeToVis($node, $id) {
        $nodes = [];
        $edges = [];
        
        if ($node['type'] == 'leaf') {
            // Leaf node
            $color = $node['class'] == 'Layak' ? '#4CAF50' : '#F44336';
            $nodes[] = [
                'id' => $id,
                'label' => $node['class'] . "\n(" . $node['samples'] . ")",
                'shape' => 'ellipse',
                'color' => $color,
                'font' => ['color' => 'white', 'size' => 14]
            ];
        } else {
            // Internal node
            $nodes[] = [
                'id' => $id,
                'label' => ucwords(str_replace('_', ' ', $node['attribute'])) . "\n(" . $node['samples'] . ")",
                'shape' => 'box',
                'color' => '#2196F3',
                'font' => ['color' => 'white', 'size' => 14]
            ];
            
            // Process children
            foreach ($node['children'] as $value => $child) {
                $child_id = $id . '_' . preg_replace('/[^a-zA-Z0-9]/', '', $value);
                $child_data = $this->convertNodeToVis($child, $child_id);
                
                $nodes = array_merge($nodes, $child_data['nodes']);
                $edges = array_merge($edges, $child_data['edges']);
                
                // Add edge
                $edges[] = [
                    'from' => $id,
                    'to' => $child_id,
                    'label' => $value,
                    'font' => ['size' => 12, 'align' => 'top']
                ];
            }
        }
        
        return ['nodes' => $nodes, 'edges' => $edges];
    }
}
