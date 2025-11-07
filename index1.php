<?php
// Assuming 'includes/header.php' and 'includes/footer.php' contain your standard header and footer HTML.
// For this example, we'll just include basic placeholders.

// includes/header.php
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agriculture Website</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f0f0, #22c55e, #171717); /* White, Green, Black gradient */
            background-size: 300% 300%;
            animation: gradientAnimation 15s ease infinite; /* Apply animation */
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">';

echo '<header class="bg-green-800 text-white py-6 shadow-md">
    <div class="container mx-auto px-4 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-shadow">Agriculture Hub</h1>
        <nav>
            <ul class="flex space-x-6 md:space-x-4 lg:space-x-6 overflow-auto whitespace-nowrap">
                <li><a href="#" class="hover:text-green-200 transition text-sm md:text-base">Home</a></li>
                <li><a href="#" class="hover:text-green-200 transition text-sm md:text-base">Products</a></li>
                <li><a href="#" class="hover:text-green-200 transition text-sm md:text-base">Services</a></li>
                <li><a href="#" class="hover:text-green-200 transition text-sm md:text-base">Contact</a></li>
                <li><a href="#" class="hover:text-green-200 transition text-sm md:text-base">About Us</a></li>
                <li><a href="#" class="hover:text-green-200 transition text-sm md:text-base">Blog</a></li>
            </ul>
        </nav>
        <button class="md:hidden text-white focus:outline-none">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M4 5h16a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zm0 6h16a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zm0 6h16a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2z"/></svg>
        </button>
    </div>
</header>

<div class="container mx-auto py-10">';
?>

<div class="mb-10">
    <div class="bg-gradient-to-br from-green-600 to-black text-white p-10 rounded-xl shadow-xl animate-fade-in">
        <h2 class="text-4xl font-bold mb-5 animate-slide-down text-shadow">Sustainable Agriculture</h2>
        <h3 class="text-2xl font-semibold mb-3 animate-slide-left text-green-200">Growing a Greener Future</h3>
        <p class="mb-6 animate-slide-right text-gray-200">Explore our commitment to environmentally friendly farming practices and high-quality, sustainable products.</p>
        <button class="bg-white text-green-700 px-8 py-3 rounded-full font-semibold hover:bg-green-100 transition animate-bounce shadow-md">Learn More</button>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition animate-fade-in delay-100">
        <h3 class="text-xl font-semibold mb-5 text-green-700 animate-pulse text-shadow">Organic Farming Practices</h3>
        <p class="mb-5 text-gray-700">Discover our dedication to organic methods, ensuring healthier produce and a thriving ecosystem.</p>
        <ul class="list-disc pl-6 space-y-3 text-gray-600">
            <li>No synthetic pesticides or fertilizers</li>
            <li>Promoting soil health and biodiversity</li>
            <li>Environmentally responsible approach</li>
        </ul>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition animate-fade-in delay-200">
        <h3 class="text-xl font-semibold mb-5 text-green-700 animate-pulse text-shadow">Fresh and Natural Produce</h3>
        <p class="text-gray-700">Experience the taste of nature with our wide range of fresh, seasonal fruits and vegetables.</p>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition animate-fade-in delay-300">
        <h3 class="text-xl font-semibold mb-5 text-green-700 animate-pulse text-shadow">Quality Dairy Products</h3>
        <p class="text-gray-700">Indulge in our creamy and nutritious dairy products, sourced from healthy, well-cared-for animals.</p>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition animate-fade-in delay-400">
        <h3 class="text-xl font-semibold mb-5 text-green-700 animate-pulse text-shadow">Innovative Agriculture</h3>
        <p class="text-gray-700">We embrace technology and modern techniques to optimize our farming processes and yields.</p>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition animate-fade-in delay-500">
        <h3 class="text-xl font-semibold mb-5 text-green-700 animate-pulse text-shadow">Community Engagement</h3>
        <p class="text-gray-700">We believe in supporting our local community and fostering strong relationships with our customers.</p>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition animate-fade-in delay-600">
        <h3 class="text-xl font-semibold mb-5 text-green-700 animate-pulse text-shadow">Exotic Fruit Collection</h3>
        <p class="text-gray-700">Discover a delightful selection of unique and flavorful exotic fruits from around the world.</p>
    </div>
</div>

<div class="mt-12 bg-white p-10 rounded-xl shadow-xl animate-zoom-in">
    <h2 class="text-3xl font-bold text-center mb-8 text-green-700 animate-wiggle text-shadow">Our Commitment to a Healthier Planet</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <div>
            <h3 class="text-xl font-semibold mb-5 animate-slide-up text-green-700 text-shadow">Our Mission</h3>
            <p class="mb-6 text-gray-700">To cultivate a sustainable future by providing high-quality, organic products while fostering environmental stewardship and community well-being.</p>
            <p class="text-gray-700">We are dedicated to responsible farming practices that nourish both people and the planet.</p>
        </div>
        <div>
            <h3 class="text-xl font-semibold mb-5 animate-slide-up delay-100 text-green-700 text-shadow">Key Features</h3>
            <ul class="list-disc pl-6 space-y-3 text-gray-600">
                <li>Eco-friendly farming techniques</li>
                <li>Locally sourced and seasonal produce</li>
                <li>Transparent and ethical practices</li>
                <li>Support for local farmers</li>
                <li>Commitment to reducing our carbon footprint</li>
            </ul>
        </div>
    </div>
</div>

<?php
// includes/footer.php
echo '</div>

<footer class="bg-gray-900 text-white py-8 mt-12 shadow-md">
    <div class="container mx-auto px-4 text-center">
        <p class="mb-2">&copy; ' . date("Y") . ' Agriculture Hub. All rights reserved.</p>
        <p class="text-gray-400">Connect with us on social media</p>
        <div class="flex justify-center space-x-4 mt-2">
            <a href="#" class="hover:text-green-400 transition"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12s4.477 10 10 10c5.523 0 10-4.477 10-10zm-3 0h-4v-3h4v3zm-7 0h-4v-7h4v7z" clip-rule="evenodd"/></svg></a>
            <a href="#" class="hover:text-green-400 transition"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12s4.477 10 10 10c5.523 0 10-4.477 10-10zm-7 5h-3v-5h3v5zm-4 0h-3v-3h3v3z" clip-rule="evenodd"/></svg></a>
        </div>
    </div>
</footer>

<style>
    /* Tailwind CSS Animations */
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }

    .animate-slide-down {
        animation: slideDown 0.5s ease-out forwards;
    }

    .animate-slide-left {
        animation: slideLeft 0.5s ease-out forwards;
    }

    .animate-slide-right {
        animation: slideRight 0.5s ease-out forwards;
    }

    .animate-bounce {
        animation: bounce 1s infinite;
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    .animate-zoom-in {
        animation: zoomIn 0.5s ease-out forwards;
    }

    .animate-wiggle {
        animation: wiggle 1s ease-in-out infinite;
    }

    /* Animation Keyframes */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideDown {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @keyframes slideLeft {
        from { transform: translateX(20px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideRight {
        from { transform: translateX(-20px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-5px);
        }
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }

    @keyframes zoomIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    @keyframes wiggle {
        0% { transform: rotate(0deg); }
        25% { transform: rotate(-3deg); }
        50% { transform: rotate(3deg); }
        75% { transform: rotate(-3deg); }
        100% { transform: rotate(0deg); }
    }
</style>

</body>
</html>';
?>