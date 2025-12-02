<?php
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/pages/candidate-auth.php');
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <div class="mb-8 fade-in">
        <h1 class="text-4xl font-bold mb-2">Assessment Tests</h1>
        <p class="text-xl opacity-90">Test your skills with our assessment platform</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="card-grid">
                <div class="card fade-in cursor-pointer" onclick="startAssessment('javascript')">
                    <h3>JavaScript Fundamentals</h3>
                    <p>Test your knowledge of JavaScript basics, DOM manipulation, and async programming.</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="badge">Beginner</span>
                        <span class="text-sm opacity-75">30 min</span>
                    </div>
                </div>

                <div class="card fade-in cursor-pointer" onclick="startAssessment('python')">
                    <h3>Python Programming</h3>
                    <p>Evaluate your Python skills with coding challenges and algorithm problems.</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="badge">Intermediate</span>
                        <span class="text-sm opacity-75">45 min</span>
                    </div>
                </div>

                <div class="card fade-in cursor-pointer" onclick="startAssessment('react')">
                    <h3>React Development</h3>
                    <p>Build components and manage state in this React-focused assessment.</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="badge">Intermediate</span>
                        <span class="text-sm opacity-75">60 min</span>
                    </div>
                </div>

                <div class="card fade-in cursor-pointer" onclick="startAssessment('design')">
                    <h3>Design Principles</h3>
                    <p>Assess your understanding of UI/UX design principles and best practices.</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="badge">Beginner</span>
                        <span class="text-sm opacity-75">30 min</span>
                    </div>
                </div>

                <div class="card fade-in cursor-pointer" onclick="startAssessment('sql')">
                    <h3>SQL Mastery</h3>
                    <p>Complex database queries and optimization techniques.</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="badge">Advanced</span>
                        <span class="text-sm opacity-75">45 min</span>
                    </div>
                </div>

                <div class="card fade-in cursor-pointer" onclick="startAssessment('ux')">
                    <h3>UX Research</h3>
                    <p>Research methodologies and user-centered design approach.</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="badge">Intermediate</span>
                        <span class="text-sm opacity-75">40 min</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="fade-in">
            <div class="glass-effect p-8 sticky top-24">
                <h2 class="text-xl font-bold mb-6">Your Results</h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-2">
                            <span>JavaScript</span>
                            <span class="font-bold">85%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 85%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span>React</span>
                            <span class="font-bold">92%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 92%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span>Design</span>
                            <span class="font-bold">78%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 78%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="assessment-modal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold" id="assessment-title">Assessment</h2>
                <button class="modal-close" onclick="closeModal('assessment-modal')" style="position: relative; background: none; border: none; cursor: pointer;">✕</button>
            </div>
            <div id="assessment-content">
                <!-- Assessment content will be loaded here -->
            </div>
        </div>
    </div>
</main>

<script>
function startAssessment(type) {
    const assessments = {
        javascript: {
            title: 'JavaScript Fundamentals',
            questions: [
                {
                    question: 'What is the output of: typeof undefined',
                    options: ['undefined', 'null', 'object', 'undefined type'],
                    correct: 0
                },
                {
                    question: 'Which keyword is used to declare a constant variable?',
                    options: ['var', 'let', 'const', 'constant'],
                    correct: 2
                }
            ]
        },
        react: {
            title: 'React Development',
            questions: [
                {
                    question: 'What is the purpose of keys in React lists?',
                    options: ['Security', 'Unique identification', 'Performance', 'All of the above'],
                    correct: 1
                }
            ]
        }
    };

    const assessment = assessments[type] || { title: 'Assessment', questions: [] };

    document.getElementById('assessment-title').textContent = assessment.title;

    let content = '<form>';
    assessment.questions.forEach((q, idx) => {
        content += `
            <div class="mb-6">
                <p class="font-semibold mb-3">${idx + 1}. ${q.question}</p>
                <div class="space-y-2">
                    ${q.options.map((option, optIdx) => `
                        <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10 cursor-pointer">
                            <input type="radio" name="q${idx}" value="${optIdx}" class="w-4 h-4">
                            <span>${option}</span>
                        </label>
                    `).join('')}
                </div>
            </div>
        `;
    });
    content += `
        <button type="submit" class="glass-button primary w-full py-3 font-semibold" onclick="submitAssessment(event)">Submit Assessment</button>
    `;
    content += '</form>';

    document.getElementById('assessment-content').innerHTML = content;
    openModal('assessment-modal');
}

function submitAssessment(e) {
    e.preventDefault();
    showAlert('Assessment submitted successfully!', 'success');
    closeModal('assessment-modal');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
