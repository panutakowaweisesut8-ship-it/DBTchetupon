<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล วิทยาลัยพณิชยการเชตุพน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for components */
        .bg-card { background-color: #fff; }
        .text-card-foreground { color: #020817; }
        .border { border-width: 1px; border-color: #e2e8f0; }
        .shadow-md { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .hover\:shadow-lg:hover { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
        .text-muted-foreground { color: #64748b; }
        .bg-primary { background-color: #9333ea; }
        .text-primary-foreground { color: #ffffff; }
        .hover\:bg-primary\/90:hover { background-color: rgba(147, 51, 234, 0.9); }
        .border-input { border-color: #e2e8f0; }
        .bg-background { background-color: #ffffff; }
        .hover\:bg-accent:hover { background-color: #f1f5f9; }
        .hover\:text-accent-foreground:hover { color: #0f172a; }
        .ring-offset-background { --tw-ring-offset-color: #ffffff; }
        .focus-visible\:ring-ring:focus-visible { --tw-ring-color: #9333ea; }
        
        /* Additional custom styles */
        .program-card-selected {
            border-color: #9333ea;
            background-color: #faf5ff;
           /* ring: 2px solid #9333ea;*/
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #eff6ff 0%, #e0e7ff 100%);
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
        }

        /* Form validation styles */
        .form-error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Loading animation */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Radio button custom styling */
        .radio-card {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .radio-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .radio-card.selected {
            border-color: #9333ea;
            background-color: #faf5ff;
            box-shadow: 0 0 0 2px #9333ea;
        }
    </style>
</head>
<body class="font-sans min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Navigation -->
  <nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center py-4">
        <a href="index.html" class="flex items-center space-x-3 text-xl font-bold text-purple-600">
          <img
            src="โลโก้วิทยาลัย.png"
            alt="โลโก้แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล"
            width="40"
            height="40"
            class="w-10 h-10 object-contain"
          />
          <span class="hidden sm:inline">แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล</span>
          <span class="sm:hidden">แผนกเทคโนโลยี</span>
        </a>
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="Home 1.html" class="text-gray-700 hover:text-purple-600 transition-colors">หน้าแรก</a>
                    <a href="Class Schedule.html" class="text-gray-700 hover:text-purple-600 transition-colors">ตรางเรียน</a>
                    <a href="Room Schedule.html" class="text-gray-700 hover:text-purple-600 transition-colors">ตรางห้อง</a>
                    <a href="Club Activities.html" class="text-gray-700 hover:text-purple-600 transition-colors">กิจกรรมชมรม</a>
                    <a href="Vocational Quiz.html" class="text-gray-700 hover:text-purple-600 transition-colors">แบบทดสอบวิชาชีพ</a>
                    <a href="Teachers.html" class="text-gray-700 hover:text-purple-600 transition-colors">ครูบุคลากร</a>
                    <a href="Interest Form.php" class="text-gray-700 hover:text-purple-600 transition-colors">แบบฟอร์มความสนใจ</a>
                    <a href="Contact Department.html" class="text-gray-700 hover:text-purple-600 transition-colors">ติดต่อแผนก</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden p-2 rounded-md text-gray-700 hover:text-purple-600 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                        <line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>
                    </svg>
                    <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 hidden">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden pb-4 hidden">
                <div class="flex flex-col space-y-2">
                    <a href="Home 1.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">หน้าแรก</a>
                    <a href="Class Schedule.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">ตรางเรียน</a>
                    <a href="Room Schedule.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">ตรางห้อง</a>
                    <a href="Club Activities.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">กิจกรรมชมรม</a>
                    <a href="Vocational Quiz.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">แบบทดสอบวิชาชีพ</a>
                    <a href="Teachers.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">ครูบุคลากร</a>
                    <a href="Interest Form.php " class="text-gray-700 hover:text-purple-600 transition-colors">แบบฟอร์มความสนใจ</a>
                    <a href="Contact Department.html" class="text-gray-700 hover:text-purple-600 py-2 px-4 rounded transition-colors">ติดต่อแผนก</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-20 px-4">
        <div class="container mx-auto text-center">
            <div class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-medium inline-block mb-4">
                วิทยาลัยพณิชยการเชตุพน
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                <span class="text-purple-600 block">แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล</span>
            </h1>
            
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                แบบฟอร์มแสดงความสนใจแผนกวิชาเทคโนโลยีธุรกิจดิจิทัล เพื่อเริ่มต้นเส้นทางสู่อนาคตที่สดใสในโลกดิจิทัล
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                <button id="register-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors text-lg">
                    ลงทะเบียนความสนใจ
                </button>
                <button id="info-btn" class="border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-8 py-3 rounded-lg font-medium transition-colors text-lg flex items-center justify-center">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    ดูข้อมูลเพิ่มเติม
                </button>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4 text-sm">
                <div class="flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-md">
                    <svg class="h-4 w-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>3 หลักสูตร</span>
                </div>
                <div class="flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-md">
                    <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 009.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>รับ 180 คน</span>
                </div>
                <div class="flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-md">
                    <svg class="h-4 w-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    <span>เรียนง่าย</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-3 gap-8 mb-16">
            <!-- Application Form -->
            <div class="lg:col-span-2" id="application-form">
                <div class="bg-white rounded-lg shadow-md border">
                    <div class="p-6 border-b">
                        <h2 class="text-lg font-semibold text-gray-900 flex items-center space-x-2">
                            <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>แบบฟอร์มแสดงความสนใจ</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <form id="interestForm" class="space-y-6" action="save_interest.php" method="POST">
                            <!-- Personal Information -->
                            <div>
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">ข้อมูลส่วนตัว</h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="firstName">ชื่อ *</label>
                                        <input type="text" id="firstName" name="firstName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="กรอกชื่อ" required>
                                        <div class="error-message hidden" id="firstName-error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="lastName">นามสกุล *</label>
                                        <input type="text" id="lastName" name="lastName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="กรอกนามสกุล" required>
                                        <div class="error-message hidden" id="lastName-error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="email">อีเมล *</label>
                                        <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="example@email.com" required>
                                        <div class="error-message hidden" id="email-error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="phone">เบอร์โทรศัพท์ *</label>
                                        <input type="tel" id="phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="08X-XXX-XXXX" required>
                                        <div class="error-message hidden" id="phone-error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="birthDate">วันเกิด *</label>
                                        <input type="date" id="birthDate" name="birthDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                        <div class="error-message hidden" id="birthDate-error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="education">การศึกษาล่าสุด *</label>
                                        <select id="education" name="education" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                                            <option value="">เลือกการศึกษา</option>
                                            <option value="m3">มัธยมศึกษาปีที่ 3</option>
                                            <option value="m6">มัธยมศึกษาปีที่ 6</option>
                                            <option value="other">อื่นๆ</option>
                                        </select>
                                        <div class="error-message hidden" id="education-error"></div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-900 mb-2" for="address">ที่อยู่ *</label>
                                    <textarea id="address" name="address" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="กรอกที่อยู่ปัจจุบัน" rows="3" required></textarea>
                                    <div class="error-message hidden" id="address-error"></div>
                                </div>
                            </div>

                            <!-- Program Selection -->
                            <div>
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">เลือกหลักสูตรที่ต้องการสมัคร</h3>
                                <div class="grid md:grid-cols-3 gap-4">
                                    <div class="radio-card border border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:shadow-lg transition-all duration-200" data-program="vocational">
                                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                            </svg>
                                        </div>
                                        <h4 class="font-semibold mb-2">ปวช.</h4>
                                        <p class="text-sm text-gray-600 mb-3">ประกาศนียบัตรวิชาชีพ (3 ปี)</p>
                                        <div class="flex items-center justify-center">
                                            <input type="radio" name="program" value="vocational" id="prog-vocational" class="mr-2">
                                            <span class="text-sm">เลือกหลักสูตรนี้</span>
                                        </div>
                                    </div>
                                    <div class="radio-card border border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:shadow-lg transition-all duration-200" data-program="higher-vocational">
                                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                            </svg>
                                        </div>
                                        <h4 class="font-semibold mb-2">ปวส.</h4>
                                        <p class="text-sm text-gray-600 mb-3">ประกาศนียบัตรวิชาชีพชั้นสูง (2 ปี)</p>
                                        <div class="flex items-center justify-center">
                                            <input type="radio" name="program" value="higher-vocational" id="prog-higher" class="mr-2">
                                            <span class="text-sm">เลือกหลักสูตรนี้</span>
                                        </div>
                                    </div>
                                    <div class="radio-card border border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:shadow-lg transition-all duration-200" data-program="dual-education">
                                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <h4 class="font-semibold mb-2">ทวิภาคี</h4>
                                        <p class="text-sm text-gray-600 mb-3">เรียน-ทำงาน (2-3 ปี)</p>
                                        <div class="flex items-center justify-center">
                                            <input type="radio" name="program" value="dual-education" id="prog-dual" class="mr-2">
                                            <span class="text-sm">เลือกหลักสูตรนี้</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="error-message hidden" id="program-error"></div>
                            </div>

                            <!-- Academic Information -->
                            <div>
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">ข้อมูลการศึกษา</h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900 mb-2" for="gpa">เกรดเฉลี่ย (GPA)</label>
                                        <input type="number" id="gpa" name="gpa" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="เช่น 3.50" step="0.01" min="0" max="4">
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-900 mb-2" for="motivation">เหตุผลที่ต้องการเรียนแผนกนี้ *</label>
                                    <textarea id="motivation" name="motivation" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="บอกเราว่าทำไมคุณถึงสนใจเรียนเทคโนโลยีธุรกิจดิจิทัล" rows="4" required></textarea>
                                    <div class="error-message hidden" id="motivation-error"></div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div>
                                <h3 class="text-lg font-semibold mb-4 text-gray-900">ข้อมูลเพิ่มเติม</h3>
                                <div class="flex items-center space-x-2">
                                    <input type="checkbox" id="hasComputer" name="hasComputer" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    <label class="text-sm font-medium text-gray-900" for="hasComputer">มีคอมพิวเตอร์/โน้ตบุ๊คส่วนตัว</label>
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="flex items-start space-x-2">
                                <input type="checkbox" id="agreeTerms" name="agreeTerms" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 mt-1" required>
                                <label class="text-sm text-gray-900 leading-relaxed" for="agreeTerms">
                                    ข้าพเจ้ายืนยันว่าข้อมูลที่กรอกเป็นความจริงทุกประการ และยินยอมให้วิทยาลัยใช้ข้อมูลเพื่อการติดต่อและประมวลผลความสนใจ
                                </label>
                            </div>

                            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-6 rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed" id="submitBtn" disabled>
                                ส่งใบสนใจ
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Important Dates -->
                <div class="bg-white rounded-lg shadow-md border">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center space-x-2">
                            <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0h6m-6 0l-2 2m8-2l2 2m-2-2v6a2 2 0 01-2 2H10a2 2 0 01-2-2v-6"/>
                            </svg>
                            <span>กำหนดการสำคัญ</span>
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm">เปิดรับความสนใจ</span>
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">1 ม.ค. - 31 มี.ค.</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm">สอบสัมภาษณ์</span>
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">1-15 เม.ย.</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm">ประกาศผล</span>
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">30 เม.ย.</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm">เปิดเรียน</span>
                            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs">15 พ.ค.</span>
                        </div>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="bg-white rounded-lg shadow-md border">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center space-x-2">
                            <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>คุณสมบัติผู้สมัคร</span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>จบ ม.3 หรือเทียบเท่า</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>อายุไม่เกิน 25 ปี</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>มีความสนใจด้านเทคโนโลยี</span>
                            </li>
                            <li class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>ผ่านการสอบสัมภาษณ์</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contact -->
                <div class="bg-white rounded-lg shadow-md border">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">ติดต่อสอบถาม</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center space-x-3">
                            <svg class="h-4 w-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span class="text-sm">02-123-4567 ต่อ 101</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm">dbt chetupon@chetupon.ac.th</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="h-4 w-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-sm">อาคาร A ชั้น 1 ห้องรับสมัคร</span>
                        </div>
                        <button class="w-full mt-4 border border-gray-300 bg-white hover:bg-gray-50 py-2 px-4 rounded-lg text-sm font-medium transition-colors flex items-center justify-center space-x-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>ดาวน์โหลดใบสนใจ PDF</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล</h3>
                    <p class="text-gray-300">พัฒนาทักษะด้านเทคโนโลยีสมัยใหม่ เตรียมความพร้อมสู่อนาคตดิจิทัล</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">เมนูหลัก</h4>
                    <ul class="space-y-2">
                        <li><a href="Class Schedule.html" class="text-gray-300 hover:text-white transition-colors">ตารางเรียน</a></li>
                        <li><a href="Room Schedule.html" class="text-gray-300 hover:text-white transition-colors">ตารางห้อง</a></li>
                        <li><a href="Club Activities.html" class="text-gray-300 hover:text-white transition-colors">กิจกรรมชมรม</a></li>
                        <li><a href="Teachers.html" class="text-gray-300 hover:text-white transition-colors">ครูบุคลากร</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">ติดต่อเรา</h4>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-3.94-3.94A19.79 19.79 0 0 1 2 4.18 2 2 0 0 1 4.18 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span class="text-gray-300">02-123-4567</span>
                        </div>
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                                <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span class="text-gray-300">dbt chetupon@chetupon.ac.th</span>
                        </div>
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                                <path d="M12 12.7a1 1 0 1 0 0-1.4A1 1 0 0 0 12 12.7Z"/><path d="M19.4 15C17.2 22.4 12 22.4 12 22.4s-5.2 0-7.4-7.4c-2.2-7.4 4.6-14.2 12-14.2 7.4 0 14.2 6.8 12 14.2Z"/>
                            </svg>
                            <span class="text-gray-300">วิทยาลัยพณิชยการเชตุพน แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">© 2025 แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล. สงวนลิขสิทธิ์.</p>
            </div>
        </div>
    </footer>

    <!-- Modal for Additional Information -->
    <div id="infoModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 class="text-2xl font-bold mb-4">ข้อมูลแผนกวิชาเทคโนโลยีธุรกิจดิจิทัล</h2>
            <p class="text-gray-600 mb-6">รายละเอียดหลักสูตรและโอกาสในการทำงาน</p>
            
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold mb-3">หลักสูตรที่เปิดสอน</h3>
                    <div class="grid md:grid-cols-3 gap-4">
                        <div class="border rounded-lg p-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-lg mb-2">ปวช. (3 ปี)</h4>
                            <p class="text-sm text-gray-600 mb-3">ประกาศนียบัตรวิชาชีพ</p>
                            <ul class="text-sm space-y-1">
                                <li>• พื้นฐานคอมพิวเตอร์</li>
                                <li>• การออกแบบเว็บไซต์</li>
                                <li>• การตลาดดิจิทัล</li>
                                <li>• การจัดการฐานข้อมูล</li>
                            </ul>
                        </div>
                        <div class="border rounded-lg p-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-lg mb-2">ปวส. (2 ปี)</h4>
                            <p class="text-sm text-gray-600 mb-3">ประกาศนียบัตรวิชาชีพชั้นสูง</p>
                            <ul class="text-sm space-y-1">
                                <li>• การพัฒนาแอปพลิเคชัน</li>
                                <li>• E-Commerce</li>
                                <li>• Data Analytics</li>
                                <li>• Digital Marketing</li>
                            </ul>
                        </div>
                        <div class="border rounded-lg p-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-lg mb-2">ทวิภาคี (2-3 ปี)</h4>
                            <p class="text-sm text-gray-600 mb-3">เรียน-ทำงาน</p>
                            <ul class="text-sm space-y-1">
                                <li>• ฝึกงานในบริษัทจริง</li>
                                <li>• รับเงินเดือนขณะเรียน</li>
                                <li>• ประสบการณ์ตรงจากงาน</li>
                                <li>• โอกาสทำงานหลังจบ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-3">โอกาสในการทำงาน</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-medium mb-2">ตำแหน่งงานที่สามารถทำได้</h4>
                            <ul class="text-sm space-y-1 text-gray-600">
                                <li>• นักพัฒนาเว็บไซต์</li>
                                <li>• นักออกแบบ UX/UI</li>
                                <li>• นักการตลาดดิจิทัล</li>
                                <li>• นักวิเคราะห์ข้อมูล</li>
                                <li>• ผู้จัดการโซเชียลมีเดีย</li>
                                <li>• ผู้ประกอบการออนไลน์</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium mb-2">เงินเดือนเริ่มต้น</h4>
                            <ul class="text-sm space-y-1 text-gray-600">
                                <li>• จบ ปวช.: 15,000-25,000 บาท</li>
                                <li>• จบ ปวส.: 20,000-35,000 บาท</li>
                                <li>• ทวิภาคี: 18,000-30,000 บาท</li>
                                <li>• มีประสบการณ์: 30,000+ บาท</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-3">สิ่งอำนวยความสะดวก</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <ul class="text-sm space-y-1 text-gray-600">
                            <li>• ห้องปฏิบัติการคอมพิวเตอร์ทันสมัย</li>
                            <li>• อินเทอร์เน็ตความเร็วสูง</li>
                            <li>• ซอฟต์แวร์ลิขสิทธิ์แท้</li>
                            <li>• ห้องสมุดดิจิทัล</li>
                        </ul>
                        <ul class="text-sm space-y-1 text-gray-600">
                            <li>• อาจารย์ผู้เชี่ยวชาญ</li>
                            <li>• โครงการฝึกงานในบริษัทชั้นนำ</li>
                            <li>• กิจกรรมพัฒนาทักษะ</li>
                            <li>• การแข่งขันระดับชาติ</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile menu functionality
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');

            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                menuIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });

            // Close mobile menu when clicking on links
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    menuIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                });
            });

            // Register button functionality
            const registerBtn = document.getElementById('register-btn');
            registerBtn.addEventListener('click', () => {
                document.getElementById('application-form').scrollIntoView({
                    behavior: 'smooth'
                });
            });

            // Info modal functionality
            const infoBtn = document.getElementById('info-btn');
            const modal = document.getElementById('infoModal');
            const closeBtn = document.querySelector('.close');

            infoBtn.addEventListener('click', () => {
                modal.classList.add('show');
            });

            closeBtn.addEventListener('click', () => {
                modal.classList.remove('show');
            });

            window.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.classList.remove('show');
                }
            });

            // Program selection functionality
            const radioCards = document.querySelectorAll('.radio-card');
            const programRadios = document.querySelectorAll('input[name="program"]');

            radioCards.forEach(card => {
                card.addEventListener('click', () => {
                    const program = card.dataset.program;
                    const radio = document.getElementById(`prog-${program}`);
                    
                    // Remove selected class from all cards
                    radioCards.forEach(c => c.classList.remove('selected'));
                    
                    // Add selected class to clicked card
                    card.classList.add('selected');
                    
                    // Check the radio button
                    radio.checked = true;
                    
                    // Validate form
                    validateForm();
                });
            });

            // Form validation
            const form = document.getElementById('interestForm');
            const submitBtn = document.getElementById('submitBtn');
            const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'birthDate', 'education', 'address', 'motivation'];

            function validateForm() {
                let isValid = true;
                
                // Check required text fields
                requiredFields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    const errorDiv = document.getElementById(`${fieldId}-error`);
                    
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('form-error');
                        if (errorDiv) {
                            errorDiv.textContent = 'กรุณากรอกข้อมูลนี้';
                            errorDiv.classList.remove('hidden');
                        }
                    } else {
                        field.classList.remove('form-error');
                        if (errorDiv) {
                            errorDiv.classList.add('hidden');
                        }
                    }
                });

                // Check program selection
                const programSelected = document.querySelector('input[name="program"]:checked');
                const programError = document.getElementById('program-error');
                
                if (!programSelected) {
                    isValid = false;
                    if (programError) {
                        programError.textContent = 'กรุณาเลือกหลักสูตร';
                        programError.classList.remove('hidden');
                    }
                } else {
                    if (programError) {
                        programError.classList.add('hidden');
                    }
                }

                // Check terms agreement
                const agreeTerms = document.getElementById('agreeTerms');
                if (!agreeTerms.checked) {
                    isValid = false;
                }

                // Enable/disable submit button
                submitBtn.disabled = !isValid;
                
                return isValid;
            }

            // Add event listeners to form fields
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                field.addEventListener('input', validateForm);
                field.addEventListener('blur', validateForm);
            });

            // Add event listener to terms checkbox
            document.getElementById('agreeTerms').addEventListener('change', validateForm);

            // Email validation
            const emailField = document.getElementById('email');
            emailField.addEventListener('blur', () => {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const errorDiv = document.getElementById('email-error');
                
                if (emailField.value && !emailRegex.test(emailField.value)) {
                    emailField.classList.add('form-error');
                    errorDiv.textContent = 'กรุณากรอกอีเมลที่ถูกต้อง';
                    errorDiv.classList.remove('hidden');
                } else {
                    emailField.classList.remove('form-error');
                    errorDiv.classList.add('hidden');
                }
                validateForm();
            });

            // Phone validation
            const phoneField = document.getElementById('phone');
            phoneField.addEventListener('blur', () => {
                const phoneRegex = /^[0-9]{10}$/;
                const errorDiv = document.getElementById('phone-error');
                const cleanPhone = phoneField.value.replace(/[-\s]/g, '');
                
                if (phoneField.value && !phoneRegex.test(cleanPhone)) {
                    phoneField.classList.add('form-error');
                    errorDiv.textContent = 'กรุณากรอกเบอร์โทรศัพท์ 10 หลัก';
                    errorDiv.classList.remove('hidden');
                } else {
                    phoneField.classList.remove('form-error');
                    errorDiv.classList.add('hidden');
                }
                validateForm();
            });

            // Form submission
            form.addEventListener('submit', (e) => {
                if (!validateForm()) {
                    e.preventDefault(); // กัน submit ถ้าข้อมูลไม่ครบ
                }
                // ถ้าข้อมูลครบ จะ submit ไป save_interest.php ตาม action ของฟอร์ม
            });

            // Initial form validation
            validateForm();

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

            // Add loading animation for images
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '1';
                });
                img.style.opacity = '0';
                img.style.transition = 'opacity 0.3s ease';
            });
        });
    </script>
</body>
</html>

