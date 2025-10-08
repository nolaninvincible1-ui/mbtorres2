</div> <!-- End main-content -->
        </div> <!-- End row -->
    </div> <!-- End container-fluid -->

    <!-- Enhanced Footer -->
    <footer class="bg-white text-center text-lg-start mt-5 border-top">
        <div class="container p-4">
            <div class="row">
                <div class="col-lg-6 col-md-12 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <h5 class="text-uppercase fw-bold text-primary">MB Torres Hardware</h5>
                    <p class="text-muted">
                        Advanced Inventory Management System<br>
                        Streamlining hardware store operations with modern technology.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="200">
                    <h6 class="text-uppercase fw-bold">Quick Links</h6>
                    <ul class="list-unstyled mb-0">
                        <li><a href="dashboard.php" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li><a href="products.php" class="text-decoration-none text-muted">Products</a></li>
                        <li><a href="sales.php" class="text-decoration-none text-muted">Sales</a></li>
                        <li><a href="reports-inventory.php" class="text-decoration-none text-muted">Reports</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="300">
                    <h6 class="text-uppercase fw-bold">System Info</h6>
                    <p class="text-muted mb-0">
                        <small>
                            Version: <?php echo APP_VERSION; ?><br>
                            User: <?php echo $_SESSION['full_name']; ?><br>
                            Role: <?php echo ucfirst($_SESSION['role']); ?><br>
                            <span id="systemStatus" class="badge bg-success">Online</span>
                        </small>
                    </p>
                </div>
            </div>
        </div>
        <div class="text-center p-3 bg-light">
            <small class="text-muted">
                © <?php echo date('Y'); ?> MB Torres Hardware. All rights reserved. | 
                <span id="lastUpdated">Last updated: <?php echo date('M j, Y g:i A'); ?></span>
            </small>
        </div>
    </footer>

    <!-- Enhanced Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Enhanced Mobile Sidebar Toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Real-time Clock
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }
        
        updateTime();
        setInterval(updateTime, 1000);

        // Enhanced DataTable Configuration
        $(document).ready(function() {
            // Global DataTable defaults
            $.extend(true, $.fn.dataTable.defaults, {
                responsive: true,
                pageLength: 25,
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });
        });

        // Enhanced Alert System
        window.showAlert = function(type, title, message, timer = 3000) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: timer,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: type,
                title: title,
                text: message
            });
        };

        // Enhanced Form Validation
        window.validateForm = function(formId, rules) {
            const form = document.getElementById(formId);
            let isValid = true;

            Object.keys(rules).forEach(fieldName => {
                const field = form.querySelector(`[name="${fieldName}"]`);
                const rule = rules[fieldName];

                if (rule.required && !field.value.trim()) {
                    showFieldError(field, rule.message || `${fieldName} is required`);
                    isValid = false;
                } else {
                    clearFieldError(field);
                }
            });

            return isValid;
        };

        function showFieldError(field, message) {
            field.classList.add('is-invalid');
            
            let errorDiv = field.parentNode.querySelector('.invalid-feedback');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.classList.add('invalid-feedback');
                field.parentNode.appendChild(errorDiv);
            }
            errorDiv.textContent = message;
        }

        function clearFieldError(field) {
            field.classList.remove('is-invalid');
            const errorDiv = field.parentNode.querySelector('.invalid-feedback');
            if (errorDiv) {
                errorDiv.remove();
            }
        }

        // Enhanced Loading States
        window.showLoading = function(element, show = true) {
            if (show) {
                element.classList.add('loading');
                element.disabled = true;
            } else {
                element.classList.remove('loading');
                element.disabled = false;
            }
        };

        // Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('input[type="search"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }

            // ESC to close modals
            if (e.key === 'Escape') {
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) {
                        bsModal.hide();
                    }
                });
                
                // Close mobile sidebar
                const sidebar = document.getElementById('mobileSidebar');
                const overlay = document.getElementById('sidebarOverlay');
                if (sidebar && sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            }
        });

        // Auto-save for forms (optional)
        window.enableAutoSave = function(formId, interval = 30000) {
            const form = document.getElementById(formId);
            if (!form) return;

            setInterval(() => {
                const formData = new FormData(form);
                const data = Object.fromEntries(formData);
                
                // Save to localStorage
                localStorage.setItem(`autosave_${formId}`, JSON.stringify({
                    data: data,
                    timestamp: Date.now()
                }));
            }, interval);
        };

        // System Status Check
        function checkSystemStatus() {
            // Simulate system status check
            const statusElement = document.getElementById('systemStatus');
            if (statusElement) {
                statusElement.className = 'badge bg-success';
                statusElement.textContent = 'Online';
            }
        }

        // Check system status every 60 seconds
        checkSystemStatus();
        setInterval(checkSystemStatus, 60000);

        // Page transition effects
        window.addEventListener('beforeunload', function() {
            document.body.style.opacity = '0.5';
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add fade-in animation to main content
        document.addEventListener('DOMContentLoaded', function() {
            const mainContent = document.querySelector('.main-content');
            if (mainContent) {
                mainContent.classList.add('fade-in');
            }
        });
    </script>
</body>
</html>