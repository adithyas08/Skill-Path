<?php
session_start();

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle login
if (isset($_POST['login'])) {
    $_SESSION['usn'] = $_POST['usn'];
    $_SESSION['email'] = $_POST['email'];
}

$isLoggedIn = isset($_SESSION['usn']) && isset($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Mentor Career Roadmap</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Login Form Styles */
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .login-card h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #667eea;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
        }

        /* Dashboard Styles */
        .dashboard {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
            min-height: 100vh;
        }

        .sidebar {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .student-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .student-info h2 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .student-info p {
            color: #666;
            margin-bottom: 5px;
        }

        .progress-section {
            margin-bottom: 30px;
        }

        .progress-section h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .progress-bar {
            background: #e1e5e9;
            height: 20px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.5s ease;
        }

        .progress-text {
            font-size: 14px;
            color: #666;
            text-align: center;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            transform: translateY(-1px);
            opacity: 0.9;
        }

        .main-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .roadmap-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .roadmap-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .phase {
            margin-bottom: 40px;
            border: 2px solid #e1e5e9;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .phase.completed {
            border-color: #27ae60;
            background: #f8fff9;
        }

        .phase-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .phase.completed .phase-header {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        }

        .phase-title {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .phase-progress {
            font-size: 1rem;
            opacity: 0.9;
        }

        .phase-content {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .phase-content.open {
            max-height: 2000px;
            padding: 20px;
        }

        .module {
            margin-bottom: 30px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }

        .module-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .module-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        .module-progress {
            font-size: 0.9rem;
            color: #666;
        }

        .checkpoints {
            display: grid;
            gap: 10px;
        }

        .checkpoint {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .checkpoint:hover {
            background: #f0f0f0;
        }

        .checkpoint input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkpoint label {
            cursor: pointer;
            flex: 1;
            font-size: 14px;
        }

        .checkpoint.completed label {
            text-decoration: line-through;
            opacity: 0.7;
        }

        /* Confetti Animation */
        .confetti {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1000;
        }

        .confetti-piece {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #667eea;
            animation: confetti-fall 3s linear;
        }

        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .sidebar {
                position: static;
            }

            .container {
                padding: 10px;
            }

            .roadmap-header h1 {
                font-size: 2rem;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                color: black;
            }

            .sidebar .action-buttons,
            .btn {
                display: none;
            }

            .phase-content {
                max-height: none !important;
                padding: 20px !important;
            }

            .checkpoint input[type="checkbox"] {
                -webkit-appearance: checkbox;
            }
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <?php if (!$isLoggedIn): ?>
    <!-- Login Form -->
    <div class="login-container">
        <div class="login-card">
            <h1>🚀 AI Mentor</h1>
            <form method="POST">
                <div class="form-group">
                    <label for="usn">University Seat Number (USN)</label>
                    <input type="text" id="usn" name="usn" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <button type="submit" name="login" class="login-btn">
                    Start Your Journey
                </button>
            </form>
        </div>
    </div>
    <?php else: ?>
    <!-- Dashboard -->
    <div class="container">
        <div class="dashboard">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="student-info">
                    <h2>👨‍🎓 Student Profile</h2>
                    <p><strong>USN:</strong> <?php echo htmlspecialchars($_SESSION['usn']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                </div>

                <div class="progress-section">
                    <h3>📊 Overall Progress</h3>
                    <div class="progress-bar">
                        <div class="progress-fill" id="overall-progress"></div>
                    </div>
                    <div class="progress-text" id="overall-progress-text">0%</div>
                </div>

                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="exportProgress()">
                        📄 Export Progress
                    </button>
                    <button class="btn btn-success" onclick="window.print()">
                        🖨 Print Report
                    </button>
                    <button class="btn btn-danger" onclick="resetProgress()">
                        🔄 Reset Progress
                    </button>
                    <form method="POST" style="margin: 0;">
                        <button type="submit" name="logout" class="btn btn-secondary" style="width: 100%;">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="roadmap-header">
                    <h1>🎯 AI Mentor Career Roadmap</h1>
                    <p>Your personalized learning journey to success</p>
                </div>

                <div id="roadmap">
                    <!-- Phases will be generated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Confetti Container -->
    <div class="confetti" id="confetti"></div>
    <?php endif; ?>

    <script>
        // Roadmap data
        const roadmapData = {
            "Beginner": {
                "Programming Fundamentals": [
                    "Learn basic programming concepts (variables, data types, operators)",
                    "Understand control structures (if-else, loops, switch)",
                    "Practice writing simple programs",
                    "Learn about functions and modular programming",
                    "Understand basic input/output operations"
                ],
                "Web Development Basics": [
                    "Learn HTML structure and semantic elements",
                    "Understand CSS styling and layout techniques",
                    "Practice creating responsive designs",
                    "Learn basic JavaScript and DOM manipulation",
                    "Build your first static website"
                ],
                "Database Fundamentals": [
                    "Understand database concepts and terminology",
                    "Learn SQL basics (SELECT, INSERT, UPDATE, DELETE)",
                    "Practice database design and normalization",
                    "Work with database relationships",
                    "Complete hands-on database exercises"
                ]
            },
            "Intermediate": {
                "Advanced Programming": [
                    "Learn object-oriented programming concepts",
                    "Understand data structures (arrays, linked lists, stacks, queues)",
                    "Practice algorithm design and analysis",
                    "Learn about error handling and debugging",
                    "Work on medium-complexity projects"
                ],
                "Full-Stack Development": [
                    "Learn a backend framework (Node.js, PHP, Python)",
                    "Understand API design and RESTful services",
                    "Learn frontend frameworks (React, Vue, or Angular)",
                    "Practice database integration",
                    "Build full-stack web applications"
                ],
                "Software Engineering": [
                    "Learn version control with Git",
                    "Understand software development lifecycle",
                    "Practice code review and collaboration",
                    "Learn testing methodologies",
                    "Work with development tools and IDEs"
                ]
            },
            "Advanced": {
                "System Design": [
                    "Understand scalability and performance concepts",
                    "Learn about system architecture patterns",
                    "Practice designing distributed systems",
                    "Understand load balancing and caching",
                    "Work on system optimization projects"
                ],
                "Advanced Technologies": [
                    "Learn cloud computing platforms (AWS, Azure, GCP)",
                    "Understand containerization (Docker, Kubernetes)",
                    "Learn about microservices architecture",
                    "Practice with DevOps tools and practices",
                    "Explore emerging technologies (AI/ML, Blockchain)"
                ],
                "Professional Skills": [
                    "Develop leadership and communication skills",
                    "Learn project management methodologies",
                    "Practice technical writing and documentation",
                    "Understand business and domain knowledge",
                    "Build a professional network"
                ]
            },
            "Capstone": {
                "Major Project": [
                    "Define project scope and requirements",
                    "Design system architecture and database",
                    "Implement core functionality",
                    "Conduct testing and quality assurance",
                    "Deploy and maintain the application"
                ],
                "Industry Preparation": [
                    "Prepare technical interview skills",
                    "Build and optimize your resume/portfolio",
                    "Practice coding challenges and algorithms",
                    "Attend networking events and job fairs",
                    "Complete internship or industry experience"
                ],
                "Continuous Learning": [
                    "Stay updated with industry trends",
                    "Contribute to open-source projects",
                    "Mentor junior developers",
                    "Pursue relevant certifications",
                    "Plan your long-term career goals"
                ]
            }
        };

        const currentUSN = '<?php echo $_SESSION['usn'] ?? ''; ?>';
        let progressData = {};

        // Initialize the application
        function init() {
            if (currentUSN) {
                loadProgress();
                renderRoadmap();
                updateProgressBars();
            }
        }

        // Load progress from localStorage
        function loadProgress() {
            const saved = localStorage.getItem(roadmap_progress_${currentUSN});
            progressData = saved ? JSON.parse(saved) : {};
        }

        // Save progress to localStorage
        function saveProgress() {
            localStorage.setItem(roadmap_progress_${currentUSN}, JSON.stringify(progressData));
            updateProgressBars();
        }

        // Render the roadmap
        function renderRoadmap() {
            const roadmapContainer = document.getElementById('roadmap');
            roadmapContainer.innerHTML = '';

            Object.keys(roadmapData).forEach((phase, phaseIndex) => {
                const phaseDiv = document.createElement('div');
                phaseDiv.className = 'phase';
                phaseDiv.id = phase-${phaseIndex};

                const phaseProgress = calculatePhaseProgress(phase);
                const isCompleted = phaseProgress === 100;
                
                if (isCompleted) {
                    phaseDiv.classList.add('completed');
                }

                const phaseHeader = document.createElement('div');
                phaseHeader.className = 'phase-header';
                phaseHeader.onclick = () => togglePhase(phaseIndex);

                phaseHeader.innerHTML = `
                    <div class="phase-title">${phase}</div>
                    <div class="phase-progress">${phaseProgress.toFixed(0)}% Complete</div>
                `;

                const phaseContent = document.createElement('div');
                phaseContent.className = 'phase-content';
                phaseContent.id = phase-content-${phaseIndex};

                Object.keys(roadmapData[phase]).forEach((module, moduleIndex) => {
                    const moduleDiv = document.createElement('div');
                    moduleDiv.className = 'module';

                    const moduleProgress = calculateModuleProgress(phase, module);
                    
                    moduleDiv.innerHTML = `
                        <div class="module-header">
                            <div class="module-title">${module}</div>
                            <div class="module-progress">${moduleProgress.toFixed(0)}% Complete</div>
                        </div>
                        <div class="checkpoints" id="checkpoints-${phaseIndex}-${moduleIndex}">
                            ${renderCheckpoints(phase, module, phaseIndex, moduleIndex)}
                        </div>
                    `;

                    phaseContent.appendChild(moduleDiv);
                });

                phaseDiv.appendChild(phaseHeader);
                phaseDiv.appendChild(phaseContent);
                roadmapContainer.appendChild(phaseDiv);
            });
        }

        // Render checkpoints for a module
        function renderCheckpoints(phase, module, phaseIndex, moduleIndex) {
            return roadmapData[phase][module].map((checkpoint, checkpointIndex) => {
                const checkpointId = ${phase}-${module}-${checkpointIndex};
                const isChecked = progressData[checkpointId] || false;
                
                return `
                    <div class="checkpoint ${isChecked ? 'completed' : ''}">
                        <input type="checkbox" 
                               id="checkpoint-${checkpointId}" 
                               ${isChecked ? 'checked' : ''}
                               onchange="updateCheckpoint('${checkpointId}', this.checked, '${phase}')">
                        <label for="checkpoint-${checkpointId}">${checkpoint}</label>
                    </div>
                `;
            }).join('');
        }

        // Toggle phase visibility
        function togglePhase(phaseIndex) {
            const content = document.getElementById(phase-content-${phaseIndex});
            content.classList.toggle('open');
        }

        // Update checkpoint status
        function updateCheckpoint(checkpointId, isChecked, phase) {
            progressData[checkpointId] = isChecked;
            saveProgress();
            
            // Update UI
            const checkpointDiv = document.querySelector(#checkpoint-${checkpointId}).closest('.checkpoint');
            checkpointDiv.classList.toggle('completed', isChecked);
            
            // Check if phase is completed
            const phaseProgress = calculatePhaseProgress(phase);
            const phaseDiv = document.querySelector(#phase-${Object.keys(roadmapData).indexOf(phase)});
            
            if (phaseProgress === 100 && !phaseDiv.classList.contains('completed')) {
                phaseDiv.classList.add('completed');
                showConfetti();
            } else if (phaseProgress < 100) {
                phaseDiv.classList.remove('completed');
            }
            
            renderRoadmap();
        }

        // Calculate progress for a specific phase
        function calculatePhaseProgress(phase) {
            let totalCheckpoints = 0;
            let completedCheckpoints = 0;

            Object.keys(roadmapData[phase]).forEach(module => {
                roadmapData[phase][module].forEach((checkpoint, index) => {
                    totalCheckpoints++;
                    const checkpointId = ${phase}-${module}-${index};
                    if (progressData[checkpointId]) {
                        completedCheckpoints++;
                    }
                });
            });

            return totalCheckpoints > 0 ? (completedCheckpoints / totalCheckpoints) * 100 : 0;
        }

        // Calculate progress for a specific module
        function calculateModuleProgress(phase, module) {
            let totalCheckpoints = roadmapData[phase][module].length;
            let completedCheckpoints = 0;

            roadmapData[phase][module].forEach((checkpoint, index) => {
                const checkpointId = ${phase}-${module}-${index};
                if (progressData[checkpointId]) {
                    completedCheckpoints++;
                }
            });

            return totalCheckpoints > 0 ? (completedCheckpoints / totalCheckpoints) * 100 : 0;
        }

        // Calculate overall progress
        function calculateOverallProgress() {
            let totalCheckpoints = 0;
            let completedCheckpoints = 0;

            Object.keys(roadmapData).forEach(phase => {
                Object.keys(roadmapData[phase]).forEach(module => {
                    roadmapData[phase][module].forEach((checkpoint, index) => {
                        totalCheckpoints++;
                        const checkpointId = ${phase}-${module}-${index};
                        if (progressData[checkpointId]) {
                            completedCheckpoints++;
                        }
                    });
                });
            });

            return totalCheckpoints > 0 ? (completedCheckpoints / totalCheckpoints) * 100 : 0;
        }

        // Update progress bars
        function updateProgressBars() {
            const overallProgress = calculateOverallProgress();
            document.getElementById('overall-progress').style.width = overallProgress + '%';
            document.getElementById('overall-progress-text').textContent = overallProgress.toFixed(0) + '%';
        }

        // Show confetti animation
        function showConfetti() {
            const confetti = document.getElementById('confetti');
            const colors = ['#667eea', '#764ba2', '#27ae60', '#e74c3c', '#f39c12'];
            
            for (let i = 0; i < 50; i++) {
                const piece = document.createElement('div');
                piece.className = 'confetti-piece';
                piece.style.left = Math.random() * 100 + '%';
                piece.style.background = colors[Math.floor(Math.random() * colors.length)];
                piece.style.animationDelay = Math.random() * 2 + 's';
                confetti.appendChild(piece);
                
                setTimeout(() => {
                    piece.remove();
                }, 3000);
            }
        }

        // Reset progress
        function resetProgress() {
            if (confirm('Are you sure you want to reset all your progress? This action cannot be undone.')) {
                progressData = {};
                saveProgress();
                renderRoadmap();
                updateProgressBars();
                alert('Progress has been reset successfully!');
            }
        }

        // Export progress as JSON
        function exportProgress() {
            const exportData = {
                usn: currentUSN,
                email: '<?php echo $_SESSION['email'] ?? ''; ?>',
                progress: progressData,
                overallProgress: calculateOverallProgress(),
                exportDate: new Date().toISOString(),
                phaseProgress: {}
            };

            Object.keys(roadmapData).forEach(phase => {
                exportData.phaseProgress[phase] = calculatePhaseProgress(phase);
            });

            const dataStr = JSON.stringify(exportData, null, 2);
            const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
            
            const exportFileDefaultName = career_roadmap_progress_${currentUSN}_${new Date().toISOString().split('T')[0]}.json;
            
            const linkElement = document.createElement('a');
            linkElement.setAttribute('href', dataUri);
            linkElement.setAttribute('download', exportFileDefaultName);
            linkElement.click();
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>