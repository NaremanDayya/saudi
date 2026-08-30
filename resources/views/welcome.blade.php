<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الموظفين والمهام</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <span class="mr-3 text-xl font-bold text-gray-800">نظام الإدارة</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-tachometer-alt ml-2"></i>
                            لوحة التحكم
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-sign-in-alt ml-2"></i>
                            تسجيل الدخول
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-blue-600 hover:to-purple-700">
                                <i class="fas fa-user-plus ml-2"></i>
                                إنشاء حساب
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <section class="gradient-bg text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">نظام إدارة الموظفين والمهام</h1>
            <p class="text-xl md:text-2xl mb-8 text-gray-100">حل متكامل لإدارة الموظفين والشركات والمهام بكفاءة عالية</p>
            <div class="flex justify-center space-x-4 space-x-reverse">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg text-lg font-bold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-rocket ml-2"></i>
                        ابدأ الآن
                    </a>
                @else
                    <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg text-lg font-bold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-rocket ml-2"></i>
                        ابدأ مجاناً
                    </a>
                    <a href="{{ route('login') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-bold hover:bg-white hover:text-blue-600 transition">
                        <i class="fas fa-sign-in-alt ml-2"></i>
                        تسجيل الدخول
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">المميزات الرئيسية</h2>
                <p class="text-xl text-gray-600">كل ما تحتاجه لإدارة فريقك بنجاح</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">إدارة الموظفين</h3>
                    <p class="text-gray-600">إضافة وتعديل وحذف بيانات الموظفين بسهولة مع تتبع ساعات العمل</p>
                </div>

                <div class="feature-card bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-building text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">إدارة الشركات</h3>
                    <p class="text-gray-600">تنظيم الشركات مع إمكانية رفع الشعارات وربطها بالموظفين</p>
                </div>

                <div class="feature-card bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-tasks text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">إدارة المهام</h3>
                    <p class="text-gray-600">إنشاء المهام وتعيينها للموظفين مع خيارات متعددة لكل مهمة</p>
                </div>

                <div class="feature-card bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-file-excel text-red-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">تصدير البيانات</h3>
                    <p class="text-gray-600">تصدير التقارير إلى Excel و PDF مع إمكانية الطباعة</p>
                </div>

                <div class="feature-card bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-search text-yellow-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">بحث وتصفية</h3>
                    <p class="text-gray-600">بحث متقدم وتصفية ذكية لجميع البيانات</p>
                </div>

                <div class="feature-card bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-indigo-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">تصميم متجاوب</h3>
                    <p class="text-gray-600">يعمل بكفاءة على جميع الأجهزة - الكمبيوتر والتابلت والموبايل</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-2xl p-12 text-center text-white">
                <h2 class="text-4xl font-bold mb-4">جاهز للبدء؟</h2>
                <p class="text-xl mb-8">انضم إلينا الآن وابدأ في إدارة فريقك بكفاءة</p>
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg text-lg font-bold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-tachometer-alt ml-2"></i>
                        الذهاب إلى لوحة التحكم
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg text-lg font-bold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-user-plus ml-2"></i>
                        إنشاء حساب مجاني
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; {{ date('Y') }} نظام إدارة الموظفين والمهام. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
</body>
</html>
