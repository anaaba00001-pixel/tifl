<?php
require 'config.php'; // يجلب الاتصال بقاعدة البيانات و CSRF token
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طفل - نظام المصادقة</title>
    <style>
        /* كل الـ CSS الخاص بك هنا - بدون تغيير */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc8 50%, #c8e6c9 100%);
            min-height: 100vh;
            direction: rtl;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 400px;
            width: 100%;
            padding: 20px;
        }

        .auth-card {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            border-radius: 50%;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.3);
        }

        .auth-title {
            font-size: 2rem;
            color: #2e7d32;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .auth-subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: right;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2e7d32;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4caf50;
            background: white;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #4caf50, #66bb6a);
            color: white;
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(76, 175, 80, 0.4);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #666;
            border: 2px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
            color: #333;
        }

        .link-btn {
            background: none;
            border: none;
            color: #4caf50;
            cursor: pointer;
            text-decoration: underline;
            font-size: 0.95rem;
            padding: 5px;
            margin: 0 5px;
        }

        .link-btn:hover {
            color: #2e7d32;
        }

        .user-type-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .user-type {
            padding: 20px 10px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        .user-type:hover {
            border-color: #4caf50;
            background: #f1f8e9;
        }

        .user-type.active {
            border-color: #4caf50;
            background: #e8f5e8;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
        }

        .user-type-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        .user-type-label {
            font-size: 0.9rem;
            color: #2e7d32;
            font-weight: bold;
        }

        .hidden {
            display: none;
        }

        .visible {
            display: block;
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .success-message {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #f44336;
        }

        .warning-message {
            background: #fff3e0;
            color: #ef6c00;
            border: 1px solid #ff9800;
        }

        .info-message {
            background: #e3f2fd;
            color: #1565c0;
            border: 1px solid #2196f3;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(45deg, #4caf50, #66bb6a);
            transition: width 0.5s ease;
        }

        .verification-code {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }

        .code-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: #f9f9f9;
        }

        .code-input:focus {
            border-color: #4caf50;
            background: white;
        }

        .countdown {
            text-align: center;
            color: #666;
            margin: 15px 0;
            font-size: 0.9rem;
        }

        .countdown.warning {
            color: #ff9800;
        }

        .countdown.expired {
            color: #f44336;
        }

        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .auth-card {
                padding: 30px 20px;
            }
            
            .user-type-selector {
                grid-template-columns: 1fr;
            }
        }

        /* أنماط إضافية للمؤشرات (من الـ JS الأصلي) */
        .password-strength, .password-match, .email-validity {
            font-size: 0.8rem;
            margin-top: 5px;
            padding: 5px;
            border-radius: 5px;
            text-align: center;
        }
        
        .password-strength.weak, .password-match.error, .email-validity.error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #f44336;
        }
        
        .password-strength.medium {
            background: #fff3e0;
            color: #ef6c00;
            border: 1px solid #ff9800;
        }
        
        .password-strength.strong, .password-match.success, .email-validity.success {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Login Screen -->
        <div id="loginScreen" class="auth-card">
            <div class="logo">طفل</div>
            <h2 class="auth-title">تسجيل الدخول</h2>
            <p class="auth-subtitle">أهلاً بك في عالم طفل التعليمي</p>
            
            <div class="user-type-selector">
                <div class="user-type active" data-type="child">
                    <span class="user-type-icon">👶</span>
                    <div class="user-type-label">طفل</div>
                </div>
                <div class="user-type" data-type="parent">
                    <span class="user-type-icon">👨‍👩‍👧‍👦</span>
                    <div class="user-type-label">ولي أمر</div>
                </div>
                <div class="user-type" data-type="admin">
                    <span class="user-type-icon">👩‍🏫</span>
                    <div class="user-type-label">مشرف</div>
                </div>
            </div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="loginUsername">اسم المستخدم أو البريد الإلكتروني</label>
                    <input type="text" id="loginUsername" name="username" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">كلمة المرور</label>
                    <input type="password" id="loginPassword" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <button class="link-btn" onclick="showForgotPassword()">نسيت كلمة المرور؟</button>
                <br><br>
                <span>ليس لديك حساب؟</span>
                <button class="link-btn" onclick="showRegister()">إنشاء حساب جديد</button>
            </div>
        </div>

        <!-- باقي الشاشات كما هي (Registration, Verification, Forgot, Reset, Success) - بدون تغيير في HTML -->
        <!-- Registration Screen -->
        <div id="registerScreen" class="auth-card hidden">
            <div class="logo">طفل</div>
            <h2 class="auth-title">إنشاء حساب جديد</h2>
            <p class="auth-subtitle">انضم إلى مجتمع طفل التعليمي</p>
            
            <div class="progress-bar">
                <div class="progress-fill" id="registerProgress" style="width: 0%"></div>
            </div>

            <form id="registerForm">
                <div class="form-group">
                    <label for="registerName">الاسم الكامل</label>
                    <input type="text" id="registerName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="registerEmail">البريد الإلكتروني</label>
                    <input type="email" id="registerEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="registerAge">العمر</label>
                    <input type="number" id="registerAge" name="age" min="5" max="100" required>
                </div>
                <div class="form-group">
                    <label for="registerPassword">كلمة المرور</label>
                    <input type="password" id="registerPassword" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="confirmPassword">تأكيد كلمة المرور</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">إنشاء الحساب</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <span>لديك حساب بالفعل؟</span>
                <button class="link-btn" onclick="showLogin()">تسجيل الدخول</button>
            </div>
        </div>

        <!-- Email Verification Screen -->
        <div id="verificationScreen" class="auth-card hidden">
            <div class="logo">طفل</div>
            <h2 class="auth-title">تحقق من بريدك الإلكتروني</h2>
            <p class="auth-subtitle">أدخل رمز التحقق المرسل إليك</p>

            <div class="info-message">
                تم إرسال رمز ال