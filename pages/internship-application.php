<?php
require_once __DIR__ . '/../includes/header.php';

$internship_id = $_GET['internship_id'] ?? null;

$internships = [
    1 => ['title' => 'Software Development Internship', 'company' => 'WiseCrew'],
    2 => ['title' => 'Product Design Internship', 'company' => 'WiseCrew'],
];

$internship = $internships[$internship_id] ?? null;

if (!$internship) {
    echo '<div class="container mx-auto px-4 py-8"><p class="text-center text-red-500">Internship not found</p></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <a href="<?php echo BASE_URL; ?>/pages/internship-detail.php?id=<?php echo $internship_id; ?>" class="glass-button mb-8 inline-block">← Back</a>

    <div class="max-w-2xl mx-auto">
        <div class="glass-effect p-8 fade-in">
            <h1 class="text-3xl font-bold mb-2">Apply for <?php echo htmlspecialchars($internship['title']); ?></h1>
            <p class="opacity-75 mb-8"><?php echo htmlspecialchars($internship['company']); ?></p>

            <div class="step-indicator mb-8">
                <div class="step active completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Details</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-label">Education</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Questions</div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-label">Review</div>
                </div>
            </div>

            <form id="internship-form" method="POST" action="<?php echo BASE_URL; ?>/api/submit-internship-application.php">
                <input type="hidden" name="internship_id" value="<?php echo htmlspecialchars($internship_id); ?>">

                <div class="mb-8" data-step="1">
                    <h2 class="text-xl font-bold mb-6">Basic Information</h2>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Full Name *</label>
                        <input type="text" name="full_name" class="form-input" placeholder="John Doe" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Email *</label>
                        <input type="email" name="email" class="form-input" placeholder="john@example.com" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Phone *</label>
                        <input type="tel" name="phone" class="form-input" placeholder="+1 (555) 123-4567" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">LinkedIn Profile</label>
                        <input type="url" name="linkedin" class="form-input" placeholder="https://linkedin.com/in/johndoe">
                    </div>
                </div>

                <div class="mb-8" data-step="2" style="display: none;">
                    <h2 class="text-xl font-bold mb-6">Education</h2>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">School/University *</label>
                        <input type="text" name="school" class="form-input" placeholder="Your university" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Degree *</label>
                        <input type="text" name="degree" class="form-input" placeholder="e.g., Bachelor's in Computer Science" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Expected Graduation *</label>
                        <input type="month" name="graduation" class="form-input" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Relevant Skills *</label>
                        <textarea name="skills" class="form-input" placeholder="List your relevant skills..." rows="4" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Resume / CV *</label>
                        <div class="border-2 border-dashed border-white/20 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition">
                            <i class="fas fa-cloud-upload-alt text-3xl mb-2 opacity-50"></i>
                            <p class="font-semibold">Upload your resume</p>
                            <input type="file" name="resume" class="form-input" style="display: none;" required accept=".pdf,.doc,.docx">
                        </div>
                    </div>
                </div>

                <div class="mb-8" data-step="3" style="display: none;">
                    <h2 class="text-xl font-bold mb-6">Assessment Questions</h2>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Why do you want to intern with us? *</label>
                        <textarea name="question_1" class="form-input" placeholder="Your answer..." rows="4" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">What projects have you worked on? *</label>
                        <textarea name="question_2" class="form-input" placeholder="Your answer..." rows="4" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">What are your career goals? *</label>
                        <textarea name="question_3" class="form-input" placeholder="Your answer..." rows="4" required></textarea>
                    </div>
                </div>

                <div class="mb-8" data-step="4" style="display: none;">
                    <h2 class="text-xl font-bold mb-6">Review Your Application</h2>
                    <div id="review-content" class="glass-effect p-6">
                        <!-- Review content will be populated here -->
                    </div>
                </div>

                <div class="flex gap-4 justify-between">
                    <button type="button" class="glass-button" onclick="previousStep()" id="prev-btn" style="display: none;">← Previous</button>
                    <button type="button" class="glass-button primary" onclick="nextStep()" id="next-btn">Next →</button>
                    <button type="submit" class="glass-button primary" id="submit-btn" style="display: none;">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
let currentStep = 1;
const totalSteps = 4;

document.addEventListener('DOMContentLoaded', function() {
    showStep(1);
});

function nextStep() {
    if (validateStep(currentStep)) {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
        }
    }
}

function previousStep() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

function showStep(step) {
    document.querySelectorAll('[data-step]').forEach(el => {
        el.style.display = 'none';
    });

    document.querySelector(`[data-step="${step}"]`).style.display = 'block';

    const stepIndicators = document.querySelectorAll('.step');
    stepIndicators.forEach((indicator, index) => {
        if (index + 1 < step) {
            indicator.classList.add('completed');
            indicator.classList.remove('active');
        } else if (index + 1 === step) {
            indicator.classList.add('active');
            indicator.classList.remove('completed');
        } else {
            indicator.classList.remove('active', 'completed');
        }
    });

    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');

    prevBtn.style.display = step > 1 ? 'block' : 'none';
    nextBtn.style.display = step < totalSteps ? 'block' : 'none';
    submitBtn.style.display = step === totalSteps ? 'block' : 'none';

    if (step === totalSteps) {
        populateReview();
    }

    gsap.to(document.querySelector(`[data-step="${step}"]`), {
        opacity: 1,
        y: 0,
        duration: 0.3,
        ease: 'power2.out'
    });
}

function validateStep(step) {
    const form = document.getElementById('internship-form');
    const inputs = form.querySelectorAll(`[data-step="${step}"] [required]`);

    let isValid = true;
    inputs.forEach(input => {
        if (!input.value) {
            input.classList.add('border-red-500');
            isValid = false;
        } else {
            input.classList.remove('border-red-500');
        }
    });

    return isValid;
}

function populateReview() {
    const formData = new FormData(document.getElementById('internship-form'));
    const review = document.getElementById('review-content');

    review.innerHTML = `
        <div class="space-y-4">
            <div>
                <p class="text-sm opacity-75">Name</p>
                <p class="font-semibold">${formData.get('full_name')}</p>
            </div>
            <div>
                <p class="text-sm opacity-75">Email</p>
                <p class="font-semibold">${formData.get('email')}</p>
            </div>
            <div>
                <p class="text-sm opacity-75">University</p>
                <p class="font-semibold">${formData.get('school')}</p>
            </div>
            <div>
                <p class="text-sm opacity-75">Degree</p>
                <p class="font-semibold">${formData.get('degree')}</p>
            </div>
        </div>
    `;
}

document.getElementById('internship-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('<?php echo BASE_URL; ?>/api/submit-internship-application.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Application submitted successfully!', 'success');
            setTimeout(() => {
                window.location.href = '<?php echo BASE_URL; ?>/pages/candidate-dashboard.php';
            }, 1500);
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        showAlert('An error occurred. Please try again.', 'error');
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
