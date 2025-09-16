<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('About Us') }}
        </h2>
    </x-slot>


    <div x-data="{ open: false }" class="relative">

    <!-- زر فتح/إغلاق -->
      <button @click="open = !open"
            class="p-2 bg-gray-700 text-white rounded-md fixed top-4 left-4 z-50 text-sm flex items-center gap-1">
        <span x-show="!open">☰</span>
        <span x-show="open">✖</span>
    </button>

    <!-- الـ Sidebar -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="-translate-x-full opacity-0"
         x-transition:enter-end="translate-x-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-x-0 opacity-100"
         x-transition:leave-end="-translate-x-full opacity-0"
         class="fixed top-0 left-0 w-64 h-full bg-white dark:bg-gray-800 shadow-lg p-6 z-40">

        <h2 class="text-lg font-bold mb-6 text-gray-700 dark:text-gray-200">     Navigation</h2>

        <nav class="flex flex-col gap-3">
            <a href="{{ route('contact') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                📞 Contact Us
            </a>
            <a href="{{ route('about') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                ℹ️ About Us
            </a>
            <a href="{{ route('categories.create') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                ➕ Add Category
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                📂 Browse Categories
            </a>
            <a href="{{ route('p.create') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                ➕ Add Property
            </a>
            <a href="{{ route('p.index') }}" class="flex items-center gap-2 p-3 rounded-md hover:bg-blue-100 dark:hover:bg-gray-700">
                🏘 Browse Properties
            </a>
        </nav>
    </div>

    <!-- Overlay لتعتيم الخلفية -->
    <div x-show="open"
         @click="open = false"
         class="fixed inset-0 bg-black bg-opacity-50 z-30"></div>
</div>


    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-16 bg-gray-50 dark:bg-gray-900">

        {{-- Hero Section --}}
        <div class="bg-yellow-100 dark:bg-yellow-900 rounded-2xl p-12 text-center shadow-lg">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">
                Welcome to <span class="text-yellow-600 dark:text-yellow-400">Aqarat Platform</span>
            </h1>
            <p class="text-gray-700 dark:text-gray-300 text-lg md:text-xl">
                Connecting property owners with seekers in a safe and reliable environment.
            </p>
        </div>

        {{-- Our Mission --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 md:p-12 flex items-start space-x-6 md:space-x-12">
            <div class="text-yellow-500 text-5xl">
                <i class="fas fa-bullseye"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-2">Our Mission</h2>
                <p class="text-gray-700 dark:text-gray-300">
                    Simplifying the search and transaction of properties for rent or sale, helping both property owners
                    and seekers find the perfect match efficiently and securely.
                </p>
            </div>
        </div>

        {{-- Our Story --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 md:p-12 flex items-start space-x-6 md:space-x-12">
            <div class="text-green-500 text-5xl">
                <i class="fas fa-history"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-2">Our Story</h2>
                <p class="text-gray-700 dark:text-gray-300">
                    Aqarat Platform started as a graduation project aimed at assisting displaced people
                    and property enthusiasts in finding apartments, lands, and other real estate opportunities.
                    Over time, it evolved into a comprehensive platform for buying, selling, and renting properties.
                </p>
            </div>
        </div>

        {{-- How It Works --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 md:p-12 flex items-start space-x-6 md:space-x-12">
            <div class="text-blue-500 text-5xl">
                <i class="fas fa-cogs"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-2">How It Works</h2>
                <ol class="list-decimal list-inside text-gray-700 dark:text-gray-300 space-y-2">
                    <li>Property owners create an account and list their properties for sale or rent.</li>
                    <li>Users browse categories or search for properties that match their needs.</li>
                    <li>Interested users can send inquiries or mark favorites to keep track.</li>
                    <li>Transactions and communication happen safely through the platform.</li>
                </ol>
            </div>
        </div>

        {{-- Contact & Support --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 md:p-12 flex items-start space-x-6 md:space-x-12 text-center justify-center">
            <div class="text-red-500 text-5xl">
                <i class="fas fa-headset"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-2">Need Help or Support?</h2>
                <p class="text-gray-700 dark:text-gray-300 mb-4">
                    Visit our <a href="{{ route('contact') }}" class="text-blue-500 hover:underline font-semibold">Contact Page</a>
                    and get in touch with our team.
                </p>
            </div>
        </div>

        {{-- Arabic Translation Toggle --}}
        <div x-data="{ showArabic: false }" class="text-center">
            <button
                @click="showArabic = !showArabic"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded shadow transition"
            >
                Arabic Translation
            </button>
            <div x-show="showArabic" x-transition class="mt-6 bg-beige-100 dark:bg-gray-900 rounded-2xl p-8 md:p-12 text-right leading-relaxed text-lg text-gray-800 dark:text-gray-200 space-y-4 shadow-lg">
                <p>أهلاً بكم في منصة <strong>عقارات</strong><br>
                نربط مالكي العقارات بالباحثين عنها في بيئة آمنة وموثوقة.</p>
                <h3 class="font-bold text-xl text-yellow-600">مهمتنا</h3>
                <p>تبسيط عملية البحث عن العقارات للإيجار أو البيع ومعاملاتها، ومساعدة كلٍّ من مالكي العقارات والباحثين عنها في العثور على الخيار الأمثل بكفاءة وأمان.</p>
                <h3 class="font-bold text-xl text-green-500">قصتنا</h3>
                <p>بدأت منصة عقارات كمشروع تخرج بهدف مساعدة النازحين وهواة العقارات في العثور على شقق وأراضي وغيرها من الفرص العقارية. ومع مرور الوقت، تطورت المنصة لتصبح منصة شاملة لشراء وبيع وتأجير العقارات.</p>
                <h3 class="font-bold text-xl text-blue-500">كيف تعمل؟</h3>
                <ul class="list-decimal list-inside space-y-1">
                    <li>يُنشئ مالكو العقارات حسابًا ويُدرجون عقاراتهم المعروضة للبيع أو الإيجار.</li>
                    <li>يتصفح المستخدمون الفئات أو يبحثون عن العقارات التي تُلبي احتياجاتهم.</li>
                    <li>يمكن للمستخدمين المهتمين إرسال استفساراتهم أو إضافة عقاراتهم إلى المفضلة لتتبعها.</li>
                    <li>تتم المعاملات والتواصل بأمان عبر المنصة.</li>
                </ul>
                <h3 class="font-bold text-xl text-red-500">هل تحتاج إلى مساعدة أو دعم؟</h3>
                <p>تفضل بزيارة صفحة "اتصل بنا" وتواصل مع فريقنا.</p>
            </div>
        </div>

    </div>
</x-app-layout>
