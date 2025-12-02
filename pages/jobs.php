<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main class="container mx-auto px-4 py-8">
    <div class="mb-8 fade-in">
        <h1 class="text-4xl font-bold mb-4">Job Opportunities</h1>
        <p class="text-xl opacity-90">Browse our latest job openings and find your next opportunity.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-8">
        <div class="lg:col-span-1">
            <div class="glass-effect p-6 sticky top-24">
                <h3 class="font-bold mb-4">Filters</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block font-semibold mb-2">Department</label>
                        <select id="department-filter" class="form-input">
                            <option value="">All Departments</option>
                            <option value="engineering">Engineering</option>
                            <option value="design">Design</option>
                            <option value="product">Product</option>
                            <option value="sales">Sales</option>
                            <option value="marketing">Marketing</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Level</label>
                        <select id="level-filter" class="form-input">
                            <option value="">All Levels</option>
                            <option value="junior">Junior</option>
                            <option value="mid">Mid-Level</option>
                            <option value="senior">Senior</option>
                            <option value="lead">Lead</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Location</label>
                        <select id="location-filter" class="form-input">
                            <option value="">All Locations</option>
                            <option value="remote">Remote</option>
                            <option value="newyork">New York</option>
                            <option value="sf">San Francisco</option>
                            <option value="london">London</option>
                            <option value="toronto">Toronto</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3">
            <div id="jobs-container" class="space-y-4">
                <!-- Jobs will be loaded here -->
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadJobs();

    document.getElementById('department-filter').addEventListener('change', loadJobs);
    document.getElementById('level-filter').addEventListener('change', loadJobs);
    document.getElementById('location-filter').addEventListener('change', loadJobs);
});

function loadJobs() {
    const department = document.getElementById('department-filter').value;
    const level = document.getElementById('level-filter').value;
    const location = document.getElementById('location-filter').value;

    fetch('<?php echo BASE_URL; ?>/api/get-jobs.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `department=${department}&level=${level}&location=${location}`
    })
    .then(response => response.json())
    .then(data => {
        displayJobs(data);
    })
    .catch(error => console.error('Error:', error));
}

function displayJobs(jobs) {
    const container = document.getElementById('jobs-container');

    if (jobs.length === 0) {
        container.innerHTML = '<div class="glass-effect p-8 text-center"><p>No jobs found matching your criteria.</p></div>';
        return;
    }

    container.innerHTML = jobs.map(job => `
        <div class="card fade-in cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>/pages/job-detail.php?id=${job.id}'">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3>${job.title}</h3>
                    <p class="text-sm opacity-75">${job.company}</p>
                </div>
                <span class="badge">${job.level}</span>
            </div>
            <p class="mb-4">${job.description}</p>
            <div class="flex gap-2 flex-wrap mb-4">
                ${job.skills.split(',').map(skill => `<span class="text-xs bg-blue-500/20 text-blue-600 px-2 py-1 rounded">${skill.trim()}</span>`).join('')}
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="opacity-75"><i class="fas fa-map-marker-alt"></i> ${job.location}</span>
                <span class="opacity-75"><i class="fas fa-briefcase"></i> ${job.type}</span>
            </div>
        </div>
    `).join('');

    document.querySelectorAll('.card').forEach(card => {
        card.style.opacity = '0';
        gsap.to(card, {
            opacity: 1,
            y: 0,
            duration: 0.5,
            ease: 'power2.out'
        });
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
