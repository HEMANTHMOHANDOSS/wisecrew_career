<?php
require_once __DIR__ . '/../includes/header.php';

$job_id = $_GET['job_id'] ?? null;

$jobs = [
    1 => ['title' => 'Senior Full Stack Developer', 'company' => 'WiseCrew'],
    2 => ['title' => 'Product Designer', 'company' => 'WiseCrew'],
    3 => ['title' => 'Junior Backend Developer', 'company' => 'WiseCrew'],
];

$job = $jobs[$job_id] ?? null;

if (!$job) {
    echo '<div class="container mx-auto px-4 py-8"><p class="text-center text-red-500">Job not found</p></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<main class="container mx-auto px-4 py-8">
    <a href="<?php echo BASE_URL; ?>/pages/job-detail.php?id=<?php echo $job_id; ?>" class="glass-button mb-8 inline-block">← Back</a>

    <div class="max-w-2xl mx-auto">
        <div class="glass-effect p-8 fade-in">
            <h1 class="text-3xl font-bold mb-2">Apply for <?php echo htmlspecialchars($job['title']); ?></h1>
            <p class="opacity-75 mb-8"><?php echo htmlspecialchars($job['company']); ?></p>

            <div class="step-indicator mb-8">
                <div class="step active completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Details</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-label">Experience</div>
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

            <form id="application-form" method="POST" action="<?php echo BASE_URL; ?>/api/submit-application.php">
                <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($job_id); ?>">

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
                        <label class="block font-semibold mb-2">Location *</label>
                        <input type="text" name="location" class="form-input" placeholder="City, Country" required>
                    </div>
                </div>

                <div class="mb-8" data-step="2" style="display: none;">
                    <h2 class="text-xl font-bold mb-6">Professional Experience</h2>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Current Job Title *</label>
                        <input type="text" name="current_title" class="form-input" placeholder="Your current position" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Years of Experience *</label>
                        <select name="years_experience" class="form-input" required>
                            <option value="">Select...</option>
                            <option value="0">0-1 years</option>
                            <option value="1">1-3 years</option>
                            <option value="3">3-5 years</option>
                            <option value="5">5-10 years</option>
                            <option value="10">10+ years</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Resume / CV *</label>
                        <div class="border-2 border-dashed border-white/20 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition">
                            <i class="fas fa-cloud-upload-alt text-3xl mb-2 opacity-50"></i>
                            <p class="font-semibold">Upload your resume</p>
                            <input type="file" name="resume" class="form-input" style="display: none;" required accept=".pdf,.doc,.docx">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Cover Letter</label>
                        <textarea name="cover_letter" class="form-input" placeholder="Tell us why you're interested in this role..." rows="6"></textarea>
                    </div>
                </div>

                <div class="mb-8" data-step="3" style="display: none;">
                    <h2 class="text-xl font-bold mb-6">Assessment Questions</h2>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Why are you interested in this position? *</label>
                        <textarea name="question_1" class="form-input" placeholder="Your answer..." rows="4" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">What are your key strengths? *</label>
                        <textarea name="question_2" class="form-input" placeholder="Your answer..." rows="4" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Can you describe a challenging project you've worked on? *</label>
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
    const form = document.getElementById('application-form');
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
    const formData = new FormData(document.getElementById('application-form'));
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
                <p class="text-sm opacity-75">Phone</p>
                <p class="font-semibold">${formData.get('phone')}</p>
            </div>
            <div>
                <p class="text-sm opacity-75">Location</p>
                <p class="font-semibold">${formData.get('location')}</p>
            </div>
        </div>
    `;
}

document.getElementById('application-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('<?php echo BASE_URL; ?>/api/submit-application.php', {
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
