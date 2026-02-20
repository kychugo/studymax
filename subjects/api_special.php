<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$feature = $_POST['feature'] ?? '';
$content = $_POST['content'] ?? '';
$subject_code = $_POST['subject_code'] ?? '';

if ($feature && $content) {
    $prompt = "";

    switch ($feature) {
        // CHINESE
        case 'essay_mentor':
            $prompt = "As a HKDSE Chinese Paper 2 examiner, analyze this essay. Provide a grade (1-5**) for Content, Language, and Organization. Give specific improvement suggestions.\n\nEssay:\n" . $content;
            break;
        case 'classical_translator':
            $prompt = "Translate this Classical Chinese passage into Modern Chinese. Identify and explain key rhetorical devices (e.g., metaphor, parallelism) and difficult vocabulary.\n\nPassage:\n" . $content;
            break;

        // ENGLISH
        case 'oral_simulator':
            $prompt = "Act as a HKDSE English Oral Examiner. This is a student's response for Part A (Group Interaction) or Part B (Individual Response). Provide feedback on Pronunciation, Vocabulary, and Ideas. Suggest better ways to express their thoughts.\n\nStudent Response:\n" . $content;
            break;
        case 'essay_analyzer':
            $prompt = "Analyze this English essay based on HKDSE Paper 2 criteria (Content, Language, Organization). Highlight grammar errors and suggest more sophisticated vocabulary (DSE Level 5+ style).\n\nEssay:\n" . $content;
            break;

        // MATH
        case 'math_solver':
            $prompt = "Solve this HKDSE Mathematics problem step-by-step. Explain the logic behind each step clearly.\n\nProblem:\n" . $content;
            break;
        case 'math_mock':
            $prompt = "Generate a mock mini-paper for HKDSE Mathematics on the topic: $content. Include 2 Multiple Choice questions and 1 Long Question with solutions.";
            break;

        // PHYSICS
        case 'phys_lab':
            $prompt = "As a HKDSE Physics teacher, explain the expected results, observations, and theoretical background for this virtual experiment: $content. Use appropriate physics laws and formulas.";
            break;
        case 'phys_formula':
            $prompt = "Explain how to apply the relevant HKDSE Physics formula to solve this problem: $content. Break down the variables and units.";
            break;

        // CHEMISTRY
        case 'chem_mol':
            $prompt = "Describe the chemical structure, bonding (ionic/covalent), and physical properties of this molecule: $content. Mention its relevance to the HKDSE Chemistry syllabus.";
            break;
        case 'chem_titrate':
            $prompt = "Guide the student through a virtual titration calculation for: $content. Explain the color changes in indicators and the molar ratio involved.";
            break;

        // BIOLOGY
        case 'biol_micro':
            $prompt = "Describe in detail what a student would observe under a light microscope for: $content. Mention key organelles or structures as per the HKDSE Biology syllabus.";
            break;
        case 'biol_genetics':
            $prompt = "Perform a genetic cross calculation for: $content. Provide the Punnett square, phenotypic ratio, and genotypic ratio. Explain the laws of inheritance involved.";
            break;

        // ICT
        case 'ict_sql':
            $prompt = "Analyze this SQL query for HKDSE ICT: $content. Explain what it does, check for syntax errors, and describe the expected output table structure.";
            break;
        case 'ict_algo':
            $prompt = "Explain the step-by-step execution of this algorithm: $content. Use a trace table if applicable to show how variables change.";
            break;

        // ECONOMICS
        case 'econ_graph':
            $prompt = "Analyze the market shift for: $content. Explain how the Demand or Supply curve shifts, and the resulting change in Equilibrium Price and Quantity. Mention the HKDSE Economics concepts used.";
            break;
        case 'econ_policy':
            $prompt = "Evaluate the economic impact of this government policy: $content. Discuss the effects on efficiency, equity, and the relevant stakeholders according to the HKDSE syllabus.";
            break;

        // BAFS
        case 'bafs_balance':
            $prompt = "Organize these accounts into a properly formatted Statement of Financial Position (Balance Sheet) according to HKAS 1: $content. Ensure Assets = Liabilities + Equity.";
            break;
        case 'bafs_strategy':
            $prompt = "Evaluate this business strategy using SWOT analysis or the 4P Marketing Mix as per the HKDSE BAFS syllabus: $content.";
            break;

        // GEOGRAPHY
        case 'geog_map':
            $prompt = "Explain the map-reading technique for: $content. Provide step-by-step instructions for calculating grid references, bearings, or gradients as required by HKDSE Geography.";
            break;
        case 'geog_case':
            $prompt = "Generate a set of summary flashcards for the HKDSE Geography case study: $content. Include key causes, impacts, and management strategies.";
            break;

        default:
            $prompt = "Analyze this for HKDSE $subject_code:\n" . $content;
    }

    $messages = [
        ['role' => 'system', 'content' => "You are an expert HKDSE $subject_code tutor. Be professional and encouraging."],
        ['role' => 'user', 'content' => $prompt]
    ];

    $response = callAI($messages);

    if (isset($response['choices'][0]['message']['content'])) {
        echo json_encode(['result' => $response['choices'][0]['message']['content']]);
    } else {
        echo json_encode(['error' => 'AI Error']);
    }
} else {
    echo json_encode(['error' => 'Missing data']);
}
?>
