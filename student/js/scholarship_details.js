 // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tabName = this.dataset.tab;
                
                // Hide all tabs
                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.remove('active');
                });
                
                // Remove active class from buttons
                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('active');
                });
                
                // Show selected tab
                document.getElementById(tabName).classList.add('active');
                this.classList.add('active');
                
                // Scroll to tab content
                setTimeout(() => {
                    document.querySelector('.tabs-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            });
        });

        // Messaging functions
        function openMessageModal() {
            document.getElementById('messageModal').classList.add('show');
        }

        function closeMessageModal() {
            document.getElementById('messageModal').classList.remove('show');
        }

        function sendMessage() {
            showToast('Message sent successfully!');
            closeMessageModal();
        }

        // Save scholarship function
        function toggleSave() {
            const btn = event.currentTarget;
            btn.classList.toggle('active');
            showToast(btn.classList.contains('active') ? 'Scholarship saved!' : 'Scholarship removed from saved');
        }

        // Toast notification
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            toastMessage.textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Close modal when clicking outside
        document.getElementById('messageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMessageModal();
            }
        });

        // Details animation
        document.querySelectorAll('details').forEach(detail => {
            detail.addEventListener('toggle', function() {
                const icon = this.querySelector('i');
                if (this.open) {
                    icon.style.transform = 'rotate(180deg)';
                } else {
                    icon.style.transform = 'rotate(0deg)';
                }
            });
        });