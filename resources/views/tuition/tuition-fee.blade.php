@extends('layouts.app')

@section('title', 'El Royalithos | Tuition Fee')
@section('content')
    <style>
        .brand-purple { color: #a22a72; }
        .bg-brand-purple { background-color: #a22a72; }
        .border-brand-purple { border-color: #a22a72; }
        .brand-red { color: #e31f21; }
        .bg-brand-red { background-color: #e31f21; }
        .hover\:text-brand-purple:hover { color: #a22a72; }
        .hover\:bg-brand-purple:hover { background-color: #a22a72; }
        .bg-gradient-brand { background: linear-gradient(to right, #a22a72, #e31f21); }
        .hover\:bg-gradient-brand-reverse:hover { background: linear-gradient(to right, #e31f21, #a22a72); }
        .text-gradient-brand { 
            background: linear-gradient(to right, #a22a72, #e31f21);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        
        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #a22a72;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .fade-out {
            opacity: 0.6;
            pointer-events: none;
        }
        
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .amount-option {
            transition: all 0.3s ease;
        }
        
        .amount-option:hover {
            transform: translateY(-2px);
        }
        
        .amount-option.selected {
            background-color: #a22a72;
            color: white;
        }
    </style>

<body class="font-inter bg-gray-50 min-h-screen">

        <!-- Flash Messages -->
    @if(session('success'))
        <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-4">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div id="error-alert" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mb-4">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-playfair font-bold text-gray-900 mb-4">Hello Chef!</h2>
            <p class="text-xl text-gray-600 font-poppins">How much are you paying today?</p>
        </div>

        <!-- Payment Options Container -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
            
            <!-- Existing Student Section -->
            <div class="bg-white p-8 border border-gray-200">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-gradient-brand mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-playfair font-semibold text-gray-900 mb-2">Existing Student</h3>
                    <p class="text-gray-600">Use your admission number to check outstanding fees</p>
                </div>

                <form id="studentForm" class="space-y-6">
                    <div>
                        <label for="admissionNumber" class="block text-sm font-medium text-gray-700 mb-2">Enter Admission Number</label>
                        <input type="text" id="admissionNumber" name="admissionNumber" 
                               class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-brand-purple focus:border-transparent"
                               placeholder="e.g., ELRXXXXX" required>
                    </div>
                    <button type="submit" id="checkBtn" 
                            class="w-full bg-gradient-brand text-white py-3 px-6 font-semibold hover: bg-gradient-brand-reverse transition-all duration-300">
                        <span class="check-text">Check</span>
                        <div class="loading-spinner hidden mx-auto"></div>
                    </button>
                </form>
            </div>

            <!-- New Payment Section -->
            <div class="bg-white p-8 border border-gray-200">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-gradient-brand mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-playfair font-semibold text-gray-900 mb-2">Custom Payment</h3>
                    <p class="text-gray-600">For new applicants or custom payments</p>
                </div>

                <form id="customForm" class="space-y-6">
                    <div>
                        <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="fullName" name="fullName" 
                               class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-brand-purple focus:border-transparent"
                               placeholder="Enter your full name" required>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" 
                               class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-brand-purple focus:border-transparent"
                               placeholder="your.email@example.com" required>
                    </div>

                    <div>
                        <label for="courseApplied" class="block text-sm font-medium text-gray-700 mb-2">Course Applied For</label>
                        <input type="text" id="courseApplied" name="courseApplied" 
                               class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-brand-purple focus:border-transparent"
                               placeholder="e.g., Professional Chef Diploma" required>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-brand-purple focus:border-transparent"
                                  placeholder="Any additional information"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-4">Select Amount to Pay</label>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <button type="button" class="amount-option bg-gray-100 p-4 text-center border border-gray-300 hover:bg-brand-purple hover:text-white" data-amount="50000">
                                <div class="font-semibold">₦50,000</div>
                            </button>
                            <button type="button" class="amount-option bg-gray-100 p-4 text-center border border-gray-300 hover:bg-brand-purple hover:text-white" data-amount="150000">
                                <div class="font-semibold">₦150,000</div>
                            </button>
                            <button type="button" class="amount-option bg-gray-100 p-4 text-center border border-gray-300 hover:bg-brand-purple hover:text-white" data-amount="300000">
                                <div class="font-semibold">₦300,000</div>
                            </button>
                            <button type="button" class="amount-option bg-gray-100 p-4 text-center border border-gray-300 hover:bg-brand-purple hover:text-white" data-amount="500000">
                                <div class="font-semibold">₦500,000</div>
                            </button>
                        </div>
                        
                        <div class="relative">
                            <input type="number" id="customAmount" name="customAmount" 
                                   class="w-full px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-brand-purple focus:border-transparent pl-8"
                                   placeholder="Enter custom amount" min="1000">
                            <span class="absolute left-3 top-3 text-gray-500">₦</span>
                        </div>
                    </div>

                    <button type="submit" id="proceedBtn" 
                            class="w-full bg-gradient-brand text-white py-3 px-6 font-semibold hover:bg-gradient-brand-reverse transition-all duration-300">
                        <span class="proceed-text">Proceed</span>
                        <div class="loading-spinner hidden mx-auto"></div>
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Student Details Modal -->
    <div id="studentModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white max-w-md w-full p-8 relative">
                <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700" onclick="closeStudentModal()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                
                <h3 class="text-2xl font-playfair font-bold text-gray-900 mb-6">Student Details</h3>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Name:</span>
                        <span class="font-semibold" id="studentName"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Admission Number:</span>
                        <span class="font-semibold" id="studentAdmission"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Course:</span>
                        <span class="font-semibold" id="studentCourse"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Start Date:</span>
                        <span class="font-semibold" id="studentStartDate"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Upfront Paid:</span>
                        <span class="font-semibold text-green-600" id="upfrontPaid"></span>
                    </div>
                    <div class="flex justify-between border-t pt-4">
                        <span class="text-gray-600">Outstanding:</span>
                        <span class="font-bold text-brand-red text-lg" id="outstanding"></span>
                    </div>
                </div>
                
                <button id="payOutstandingBtn" 
                        class="w-full bg-gradient-brand text-white py-3 px-6 font-semibold hover:bg-gradient-brand-reverse transition-all duration-300">
                    <span class="pay-text">Pay Outstanding</span>
                    <div class="loading-spinner hidden mx-auto"></div>
                </button>
            </div>
        </div>
    </div>

    <!-- Payment Confirmation Modal -->
    <div id="confirmationModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white max-w-md w-full p-8 relative">
                <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700" onclick="closeConfirmationModal()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                
                <h3 class="text-2xl font-playfair font-bold text-gray-900 mb-6">Confirm Payment</h3>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Name:</span>
                        <span class="font-semibold" id="confirmName"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-semibold" id="confirmEmail"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Course:</span>
                        <span class="font-semibold" id="confirmCourse"></span>
                    </div>
                    <div class="flex justify-between border-t pt-4">
                        <span class="text-gray-600">Amount to Pay:</span>
                        <span class="font-bold text-brand-purple text-lg" id="confirmAmount"></span>
                    </div>
                </div>
                
                <button id="payNowBtn" 
                        class="w-full bg-gradient-brand text-white py-3 px-6 font-semibold hover:bg-gradient-brand-reverse transition-all duration-300">
                    <span class="paynow-text">Pay Now</span>
                    <div class="loading-spinner hidden mx-auto"></div>
                </button>
            </div>
        </div>
    </div>

    <script>
        // CSRF Token setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        let selectedAmount = 0;
        let currentPaymentData = {};

        // Helper function to make API calls
        async function makeRequest(url, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            };

            if (data) {
                options.body = JSON.stringify(data);
            }

            try {
                const response = await fetch(url, options);
                const result = await response.json();
                return result;
            } catch (error) {
                console.error('Request failed:', error);
                return { success: false, message: 'Network error occurred' };
            }
        }

        // Student form submission
        document.getElementById('studentForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const admissionNumber = document.getElementById('admissionNumber').value.trim().toUpperCase();
            const checkBtn = document.getElementById('checkBtn');
            
            // Show loading state
            checkBtn.classList.add('fade-out');
            checkBtn.querySelector('.check-text').style.display = 'none';
            checkBtn.querySelector('.loading-spinner').classList.remove('hidden');
            
            // Make API call to check student
            const result = await makeRequest('/tuition/check-student', 'POST', {
                admission_number: admissionNumber
            });

            // Reset button state
            checkBtn.classList.remove('fade-out');
            checkBtn.querySelector('.check-text').style.display = 'inline';
            checkBtn.querySelector('.loading-spinner').classList.add('hidden');

            if (result.success) {
                const student = result.data;
                
                // Populate modal with student data
                document.getElementById('studentName').textContent = student.name;
                document.getElementById('studentAdmission').textContent = student.admission;
                document.getElementById('studentCourse').textContent = student.course;
                document.getElementById('studentStartDate').textContent = student.start_date;
                document.getElementById('upfrontPaid').textContent = student.formatted_upfront;
                document.getElementById('outstanding').textContent = student.formatted_outstanding;
                
                // Store current payment data
                currentPaymentData = {
                    type: 'existing_student',
                    admission_number: admissionNumber,
                    title: student.course || 'N/A',
                    name: student.name,
                    email: student.email,
                    amount: student.outstanding

                };
                
                // Show modal
                document.getElementById('studentModal').classList.remove('hidden');
            } else {
                alert(result.message || 'Student not found. Please check your admission number.');
            }
        });

        // Amount selection for custom payment
        document.querySelectorAll('.amount-option').forEach(button => {
            button.addEventListener('click', function() {
                // Remove selected class from all options
                document.querySelectorAll('.amount-option').forEach(btn => btn.classList.remove('selected'));
                
                // Add selected class to clicked option
                this.classList.add('selected');
                
                // Set selected amount
                selectedAmount = parseInt(this.dataset.amount);
                
                // Clear custom amount input
                document.getElementById('customAmount').value = '';
            });
        });

        // Custom amount input
        document.getElementById('customAmount').addEventListener('input', function() {
            // Remove selected class from all preset options
            document.querySelectorAll('.amount-option').forEach(btn => btn.classList.remove('selected'));
            
            // Set selected amount to custom value
            selectedAmount = parseInt(this.value) || 0;
        });

        // Custom form submission
        document.getElementById('customForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('fullName').value.trim();
            const email = document.getElementById('email').value.trim();
            const courseApplied = document.getElementById('courseApplied').value.trim();
            const notes = document.getElementById('notes').value.trim();
            const customAmount = document.getElementById('customAmount').value;
            
            if (selectedAmount === 0 && !customAmount) {
                alert('Please select an amount or enter a custom amount.');
                return;
            }
            
            const finalAmount = customAmount ? parseInt(customAmount) : selectedAmount;
            
            if (finalAmount < 1000) {
                alert('Minimum payment amount is ₦1,000.');
                return;
            }
            
            const proceedBtn = document.getElementById('proceedBtn');
            
            // Show loading state
            proceedBtn.classList.add('fade-out');
            proceedBtn.querySelector('.proceed-text').style.display = 'none';
            proceedBtn.querySelector('.loading-spinner').classList.remove('hidden');
            
            setTimeout(() => {
                // Store payment data
                currentPaymentData = {
                    type: 'custom_payment',
                    name: name,
                    email: email,
                    course: courseApplied,
                    amount: finalAmount,
                    notes: notes
                };
                
                // Populate confirmation modal
                document.getElementById('confirmName').textContent = name;
                document.getElementById('confirmEmail').textContent = email;
                document.getElementById('confirmCourse').textContent = courseApplied;
                document.getElementById('confirmAmount').textContent = `₦${finalAmount.toLocaleString()}`;
                
                // Show confirmation modal
                document.getElementById('confirmationModal').classList.remove('hidden');
                
                // Reset button state
                proceedBtn.classList.remove('fade-out');
                proceedBtn.querySelector('.proceed-text').style.display = 'inline';
                proceedBtn.querySelector('.loading-spinner').classList.add('hidden');
            }, 500);
        });

        // Pay Outstanding button
        document.getElementById('payOutstandingBtn').addEventListener('click', function() {
            const payBtn = this;
            
            // Show loading state
            payBtn.classList.add('fade-out');
            payBtn.querySelector('.pay-text').style.display = 'none';
            payBtn.querySelector('.loading-spinner').classList.remove('hidden');
            
            setTimeout(() => {
                // Close student modal and show confirmation
                document.getElementById('studentModal').classList.add('hidden');
                
                // Populate confirmation modal
                document.getElementById('confirmName').textContent = currentPaymentData.name;
                document.getElementById('confirmEmail').textContent = currentPaymentData.email;
                document.getElementById('confirmCourse').textContent = currentPaymentData.title;
                document.getElementById('confirmAmount').textContent = `₦${currentPaymentData.amount.toLocaleString()}`;
                
                // Show confirmation modal
                document.getElementById('confirmationModal').classList.remove('hidden');
                
                // Reset button state
                payBtn.classList.remove('fade-out');
                payBtn.querySelector('.pay-text').style.display = 'inline';
                payBtn.querySelector('.loading-spinner').classList.add('hidden');
            }, 500);
        });

        // Pay Now button
        document.getElementById('payNowBtn').addEventListener('click', async function() {
            const payNowBtn = this;
            
            // Show loading state
            payNowBtn.classList.add('fade-out');
            payNowBtn.querySelector('.paynow-text').style.display = 'none';
            payNowBtn.querySelector('.loading-spinner').classList.remove('hidden');
            
            let result;
            
            if (currentPaymentData.type === 'existing_student') {
                // Process existing student payment
                result = await makeRequest('/tuition/process-existing-student', 'POST', {
                    admission_number: currentPaymentData.admission_number
                });
            } else {
                // Process custom payment
                result = await makeRequest('/tuition/process-custom-payment', 'POST', {
                    full_name: currentPaymentData.name,
                    email: currentPaymentData.email,
                    course_applied_for: currentPaymentData.course,
                    amount: currentPaymentData.amount,
                    notes: currentPaymentData.notes
                });
            }

            // Reset button state
            payNowBtn.classList.remove('fade-out');
            payNowBtn.querySelector('.paynow-text').style.display = 'inline';
            payNowBtn.querySelector('.loading-spinner').classList.add('hidden');

            if (result.success) {
                // Redirect to Paystack payment page
                window.location.href = result.data.authorization_url;
            } else {
                alert(result.message || 'Payment processing failed. Please try again.');
            }
        });

        // Modal close functions
        function closeStudentModal() {
            document.getElementById('studentModal').classList.add('hidden');
        }

        function closeConfirmationModal() {
            document.getElementById('confirmationModal').classList.add('hidden');
        }

        // Close modals when clicking overlay
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function() {
                this.parentElement.classList.add('hidden');
            });
        });

        // Auto-hide flash messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('#success-alert, #error-alert');
            alerts.forEach(alert => {
                if (alert) {
                    alert.style.display = 'none';
                }
            });
        }, 5000);
    </script>
</body>
@endsection