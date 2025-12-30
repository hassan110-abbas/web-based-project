/* =============================================
   Fitness Pro Gym - Admin Panel JavaScript
   ============================================= */

// Check Admin Login
document.addEventListener('DOMContentLoaded', function() {
    const isLoggedIn = localStorage.getItem('adminLoggedIn');
    const currentPage = window.location.pathname;
    
    if (!isLoggedIn || isLoggedIn !== 'true') {
        if (!currentPage.includes('admin-login.html')) {
            window.location.href = '../admin-login.html';
        }
    }
    
    // Load admin data
    const adminData = JSON.parse(localStorage.getItem('adminData'));
    if (adminData) {
        const adminName = document.getElementById('adminName');
        if (adminName) {
            adminName.textContent = adminData.fullname || 'Admin';
        }
    }
    
    // Initialize dashboard
    initDashboard();
});

// Logout Function
function logout() {
    localStorage.removeItem('adminLoggedIn');
    localStorage.removeItem('adminData');
    window.location.href = '../admin-login.html';
}

// Sidebar Toggle
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');
const mobileToggle = document.getElementById('mobileToggle');

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
    });
}

if (mobileToggle) {
    mobileToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });
}

// Close sidebar on mobile when clicking outside
document.addEventListener('click', function(e) {
    if (window.innerWidth <= 992) {
        if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    }
});

// Initialize Dashboard
async function initDashboard() {
    // Set current date
    const dateDisplay = document.getElementById('currentDate');
    if (dateDisplay) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateDisplay.textContent = new Date().toLocaleDateString('en-US', options);
    }
    
    // Load dashboard data
    await loadDashboardStats();
    await loadRecentMembers();
    await loadExpiringMembers();
}

// Load Dashboard Stats
async function loadDashboardStats() {
    try {
        const response = await fetch('../backend/api/admin_stats.php');
        const result = await response.json();
        
        if (result.success) {
            const data = result.data;
            
            // Update stat cards
            updateElement('totalMembers', data.total_members);
            updateElement('activeMembers', data.active_members);
            updateElement('expiredMembers', data.expired_members);
            updateElement('monthlyRevenue', formatNumber(data.monthly_revenue));
            
            // Update plan counts
            updateElement('basicCount', data.plans.basic);
            updateElement('standardCount', data.plans.standard);
            updateElement('premiumCount', data.plans.premium);
            updateElement('annualCount', data.plans.annual);
            
            // Update plan bars
            const total = data.total_members || 1;
            updateBarWidth('basicBar', (data.plans.basic / total) * 100);
            updateBarWidth('standardBar', (data.plans.standard / total) * 100);
            updateBarWidth('premiumBar', (data.plans.premium / total) * 100);
            updateBarWidth('annualBar', (data.plans.annual / total) * 100);
            
            // Update shift counts
            updateElement('morningCount', data.shifts.morning);
            updateElement('afternoonCount', data.shifts.afternoon);
            updateElement('eveningCount', data.shifts.evening);
            
            // Update goals
            updateElement('weightlossGoal', data.goals.weightloss);
            updateElement('muscleGoal', data.goals.muscle);
            updateElement('fitnessGoal', data.goals.fitness);
            updateElement('strengthGoal', data.goals.strength);
            updateElement('flexibilityGoal', data.goals.flexibility);
        }
    } catch (error) {
        console.error('Error loading stats:', error);
        // Show demo data if API fails
        showDemoData();
    }
}

// Show Demo Data (when API not available)
function showDemoData() {
    updateElement('totalMembers', '125');
    updateElement('activeMembers', '98');
    updateElement('expiredMembers', '27');
    updateElement('monthlyRevenue', '385,000');
    
    updateElement('basicCount', '45');
    updateElement('standardCount', '35');
    updateElement('premiumCount', '30');
    updateElement('annualCount', '15');
    
    updateBarWidth('basicBar', 36);
    updateBarWidth('standardBar', 28);
    updateBarWidth('premiumBar', 24);
    updateBarWidth('annualBar', 12);
    
    updateElement('morningCount', '42');
    updateElement('afternoonCount', '28');
    updateElement('eveningCount', '55');
    
    updateElement('weightlossGoal', '35');
    updateElement('muscleGoal', '42');
    updateElement('fitnessGoal', '28');
    updateElement('strengthGoal', '15');
    updateElement('flexibilityGoal', '5');
}

// Load Recent Members
async function loadRecentMembers() {
    const table = document.getElementById('recentMembersTable');
    if (!table) return;
    
    try {
        const response = await fetch('../backend/api/get_members.php?limit=5');
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
            table.innerHTML = result.data.map(member => `
                <tr>
                    <td>
                        <div class="member-cell">
                            <div class="member-avatar">${getInitials(member.fullname)}</div>
                            <div>
                                <div class="member-name">${member.fullname}</div>
                                <div class="member-id">${member.member_id}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="plan-badge ${member.membership_plan}">${capitalizeFirst(member.membership_plan)}</span></td>
                    <td><span class="status-badge ${member.status}">${capitalizeFirst(member.status)}</span></td>
                    <td>${formatDate(member.registration_date)}</td>
                </tr>
            `).join('');
        } else {
            table.innerHTML = '<tr><td colspan="4" class="empty-state"><p>No members found</p></td></tr>';
        }
    } catch (error) {
        console.error('Error loading members:', error);
        // Show demo data
        showDemoMembers(table);
    }
}

// Show Demo Members
function showDemoMembers(table) {
    const demoMembers = [
        { fullname: 'Hassan Abbas', member_id: 'FPG20250001', membership_plan: 'premium', status: 'active', registration_date: '2025-12-28' },
        { fullname: 'Ali Khan', member_id: 'FPG20250002', membership_plan: 'basic', status: 'active', registration_date: '2025-12-27' },
        { fullname: 'Ahmed Raza', member_id: 'FPG20250003', membership_plan: 'standard', status: 'active', registration_date: '2025-12-26' },
        { fullname: 'Usman Ali', member_id: 'FPG20250004', membership_plan: 'annual', status: 'active', registration_date: '2025-12-25' },
        { fullname: 'Bilal Shah', member_id: 'FPG20250005', membership_plan: 'basic', status: 'expired', registration_date: '2025-12-20' }
    ];
    
    table.innerHTML = demoMembers.map(member => `
        <tr>
            <td>
                <div class="member-cell">
                    <div class="member-avatar">${getInitials(member.fullname)}</div>
                    <div>
                        <div class="member-name">${member.fullname}</div>
                        <div class="member-id">${member.member_id}</div>
                    </div>
                </div>
            </td>
            <td><span class="plan-badge ${member.membership_plan}">${capitalizeFirst(member.membership_plan)}</span></td>
            <td><span class="status-badge ${member.status}">${capitalizeFirst(member.status)}</span></td>
            <td>${formatDate(member.registration_date)}</td>
        </tr>
    `).join('');
}

// Load Expiring Members
async function loadExpiringMembers() {
    const list = document.getElementById('expiringList');
    const badge = document.getElementById('expiringBadge');
    if (!list) return;
    
    try {
        const response = await fetch('../backend/api/get_expiring.php');
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
            if (badge) badge.textContent = result.data.length;
            
            list.innerHTML = result.data.map(member => `
                <div class="expiring-item">
                    <div class="expiring-info">
                        <div class="expiring-avatar">${getInitials(member.fullname)}</div>
                        <div>
                            <div class="expiring-name">${member.fullname}</div>
                            <div class="expiring-days">${member.days_remaining} days left</div>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            if (badge) badge.textContent = '0';
            list.innerHTML = '<div class="empty-state"><i class="ri-check-double-line"></i><p>No expiring memberships</p></div>';
        }
    } catch (error) {
        console.error('Error loading expiring members:', error);
        // Show demo data
        showDemoExpiring(list, badge);
    }
}

// Show Demo Expiring
function showDemoExpiring(list, badge) {
    const demoExpiring = [
        { fullname: 'Kamran Ali', days_remaining: 3 },
        { fullname: 'Farhan Ahmed', days_remaining: 5 },
        { fullname: 'Imran Khan', days_remaining: 7 }
    ];
    
    if (badge) badge.textContent = demoExpiring.length;
    
    list.innerHTML = demoExpiring.map(member => `
        <div class="expiring-item">
            <div class="expiring-info">
                <div class="expiring-avatar">${getInitials(member.fullname)}</div>
                <div>
                    <div class="expiring-name">${member.fullname}</div>
                    <div class="expiring-days">${member.days_remaining} days left</div>
                </div>
            </div>
        </div>
    `).join('');
}

// Helper Functions
function updateElement(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
}

function updateBarWidth(id, percent) {
    const el = document.getElementById(id);
    if (el) el.style.width = percent + '%';
}

function getInitials(name) {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
}

function capitalizeFirst(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function formatNumber(num) {
    if (!num) return '0';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Active Nav Link
function setActiveNavLink() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
}

setActiveNavLink();
