@extends('layouts.app')

@section('title', 'El Royalithos | Blog')
@section('content')

<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="#" class="text-sm text-gray-600 hover:text-brand-purple">← Back to Blog</a>
            </div>
            <div class="text-lg font-playfair font-semibold text-gradient-brand">
                El Royalithos Catering Institute
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<article class="max-w-4xl mx-auto px-4 py-8">
    <!-- Header -->
    <header class="mb-8">
        <div class="text-sm text-gray-500 mb-2">
            <span class="brand-purple">Culinary Techniques</span> • 15 Apr 2025 • 8 min read
        </div>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-gray-900 mb-4">
            Mastering Knife Skills: The Foundation of Great Cooking
        </h1>
        <p class="text-lg text-gray-600 mb-6">
            Discover essential knife techniques taught at our academy to elevate your prep game and transform your cooking experience.
        </p>
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-4 text-sm text-gray-500">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-brand-purple text-white flex items-center justify-center text-xs font-semibold">
                        CN
                    </div>
                    <span>By Chef Naya</span>
                </div>
            </div>
            <!-- Social Sharing & Actions -->
            <div class="flex items-center space-x-4">
                <button class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    <span class="text-sm">152</span>
                </button>
                <button class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                    </svg>
                    <span class="text-sm">Share</span>
                </button>
                <button class="text-gray-500 hover:text-brand-purple">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                    </svg>
                </button>
            </div>
        </div>
        <!-- Post Stats -->
        <div class="flex items-center space-x-6 text-sm text-gray-500 border-b border-gray-200 pb-4">
            <span>1,243 views</span>
            <span>24 comments</span>
            <span>Published 3 days ago</span>
        </div>
    </header>

    <!-- Hero Image -->
    <div class="mb-8">
        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=1200&h=600&fit=crop&crop=center" 
             alt="Professional chef demonstrating knife skills" 
             class="w-full h-96 object-cover">
        <p class="text-sm text-gray-500 mt-2 text-center italic">Professional knife skills are the foundation of efficient cooking</p>
    </div>

    <!-- Blog Content -->
    <div class="prose text-gray-800 max-w-none">
        <p>
            In the world of professional cooking, there's one skill that separates novice cooks from seasoned chefs: knife skills. The ability to handle a knife with precision, speed, and safety isn't just about looking professional—it's about fundamentally changing how you approach cooking.
        </p>

        <p>
            At our Culinary Academy, we begin every program with knife skills because we know that mastering this foundation will accelerate every other aspect of your culinary journey. Whether you're dicing onions for a mirepoix or julienning vegetables for a garnish, proper knife technique will save you time, improve your results, and keep you safe in the kitchen.
        </p>

        <h2 class="text-2xl font-playfair font-semibold brand-purple mt-8 mb-4">The Essential Knives Every Chef Needs</h2>

        <p>
            Before we dive into techniques, let's talk about the tools. You don't need a drawer full of knives to cook like a pro. In fact, most professional chefs rely on just three essential knives for 90% of their prep work.
        </p>

        <!-- Image in content -->
        <div class="my-8">
            <img src="https://images.unsplash.com/photo-1594736797933-d0402ba2fe65?w=1200&h=600&fit=crop&crop=center" 
                 alt="Essential kitchen knives laid out on cutting board" 
                 class="w-full h-80 object-cover">
            <p class="text-sm text-gray-500 mt-2 text-center italic">The holy trinity: chef's knife, paring knife, and serrated knife</p>
        </div>

        <p>
            The <strong>chef's knife</strong> is your workhorse—typically 8 to 10 inches long, it handles everything from chopping vegetables to breaking down proteins. The <strong>paring knife</strong> excels at detailed work like peeling and trimming. Finally, a <strong>serrated knife</strong> cuts through bread and tomatoes without crushing them.
        </p>

        <h2 class="text-2xl font-playfair font-semibold brand-purple mt-8 mb-4">Proper Grip and Stance</h2>

        <p>
            Many home cooks hold their knife like a pencil, but this grip lacks control and power. The proper grip involves wrapping your thumb and forefinger around the blade itself, just above the handle. This "pinch grip" gives you maximum control over the knife's movement.
        </p>

        <p>
            Your stance is equally important. Stand with your feet shoulder-width apart, with your cutting board at a comfortable height—typically around your hip level. Your non-knife hand should form a "claw" to guide and protect your fingers while holding the ingredient steady.
        </p>

        <!-- Another image -->
        <div class="my-8">
            <img src="https://images.unsplash.com/photo-1556909509-f3e13c2068c6?w=1200&h=600&fit=crop&crop=center" 
                 alt="Chef demonstrating proper knife grip technique" 
                 class="w-full h-80 object-cover">
            <p class="text-sm text-gray-500 mt-2 text-center italic">The pinch grip provides superior control and precision</p>
        </div>

        <h2 class="text-2xl font-playfair font-semibold brand-purple mt-8 mb-4">The Rock Chop: Your Foundation Technique</h2>

        <p>
            The rock chop is the most fundamental cutting technique, and once you master it, you'll find your prep time cut in half. The technique involves keeping the tip of your knife on the cutting board and using a rocking motion to slice through ingredients.
        </p>

        <p>
            Start slowly and focus on consistency rather than speed. Speed will come naturally as your muscle memory develops. Remember, the knife should do the work—you shouldn't need to apply excessive pressure.
        </p>

        <h3 class="text-xl font-playfair font-medium brand-purple mt-6 mb-3">Practicing Your Cuts</h3>

        <p>
            Begin with onions—they're forgiving and you'll use the technique often. Practice your dice cuts: large dice (¾ inch), medium dice (½ inch), small dice (¼ inch), and brunoise (⅛ inch). Each size has its place in cooking, affecting both cooking time and final presentation.
        </p>

        <!-- Final image -->
        <div class="my-8">
            <img src="https://images.unsplash.com/photo-1556909114-4f5ba7c3bc1f?w=1200&h=600&fit=crop&crop=center" 
                 alt="Perfectly diced vegetables showing different cut sizes" 
                 class="w-full h-80 object-cover">
            <p class="text-sm text-gray-500 mt-2 text-center italic">Consistent knife cuts ensure even cooking and professional presentation</p>
        </div>

        <h2 class="text-2xl font-playfair font-semibold brand-purple mt-8 mb-4">Safety First</h2>

        <p>
            A sharp knife is a safe knife. This might seem counterintuitive, but dull knives require more pressure and are more likely to slip. Keep your knives sharp, always cut away from your body, and never try to catch a falling knife.
        </p>

        <p>
            Maintain a clean, dry cutting board and wipe your knife clean between different ingredients to prevent cross-contamination. These habits will become second nature with practice.
        </p>

        <h2 class="text-2xl font-playfair font-semibold brand-purple mt-8 mb-4">The Path Forward</h2>

        <p>
            Mastering knife skills is a journey, not a destination. Even seasoned chefs continue to refine their technique throughout their careers. The key is consistent practice and patience with yourself as you develop these fundamental skills.
        </p>

        <p>
            At our Culinary Academy, we provide hands-on instruction and personalized feedback to help you develop proper technique from the start. Whether you're just beginning your culinary journey or looking to refine existing skills, our knife skills workshops provide the foundation you need to excel in the kitchen.
        </p>

        <p>
            Remember, every great dish starts with great prep work, and great prep work starts with great knife skills. Take the time to master this fundamental technique, and you'll see the difference in every dish you create.
        </p>
    </div>

    <!-- Tags -->
    <div class="mt-8 pt-6 border-t border-gray-200">
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-gray-100 text-gray-700">knife skills</span>
            <span class="text-xs px-3 py-1 bg-gray-100 text-gray-700">culinary techniques</span>
            <span class="text-xs px-3 py-1 bg-gray-100 text-gray-700">cooking basics</span>
            <span class="text-xs px-3 py-1 bg-gray-100 text-gray-700">professional cooking</span>
            <span class="text-xs px-3 py-1 bg-gray-100 text-gray-700">food prep</span>
        </div>
    </div>

    <!-- Author Bio -->
    <div class="mt-12 p-6 bg-white border border-gray-200">
        <div class="flex items-start space-x-4">
            <div class="w-16 h-16 bg-brand-purple text-white flex items-center justify-center text-lg font-semibold">
                CN
            </div>
            <div>
                <h3 class="text-lg font-semibold font-playfair text-gray-900">Chef Naya</h3>
                <p class="text-brand-purple text-sm mb-2">Head Instructor, Culinary Techniques</p>
                <p class="text-gray-600 text-sm mb-3">
                    With over 15 years of experience in professional kitchens and culinary education, Chef Naya specializes in foundational cooking techniques. She has trained hundreds of aspiring chefs and believes that mastering the basics is the key to culinary excellence.
                </p>
                <div class="flex space-x-3 text-sm">
                    <a href="#" class="text-brand-purple hover:text-brand-red">View Profile</a>
                    <a href="#" class="text-brand-purple hover:text-brand-red">All Posts</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="mt-12">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-playfair font-semibold text-gray-900">Comments (24)</h3>
            <div class="flex items-center space-x-3 text-sm">
                <select class="border border-gray-300 px-3 py-1 text-gray-700">
                    <option>Newest first</option>
                    <option>Oldest first</option>
                    <option>Most liked</option>
                </select>
            </div>
        </div>

        <!-- Comment Form -->
        <div class="mb-8 p-6 bg-gray-50 border border-gray-200">
            <h4 class="font-semibold text-gray-900 mb-4">Leave a Comment</h4>
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="text" placeholder="Your Name" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple">
                    <input type="email" placeholder="Your Email" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple">
                </div>
                <input type="url" placeholder="Website (optional)" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple">
                <textarea rows="4" placeholder="Your comment..." class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple resize-vertical"></textarea>
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-gray-600">
                        <input type="checkbox" class="mr-2">
                        Save my name and email for next time
                    </label>
                    <button type="submit" class="px-6 py-2 bg-brand-purple text-white font-medium hover:bg-brand-red transition-colors">
                        Post Comment
                    </button>
                </div>
            </form>
        </div>

        <!-- Comments List -->
        <div class="space-y-6">
            <!-- Comment 1 -->
            <div class="border-b border-gray-200 pb-6">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 bg-gray-300 flex items-center justify-center text-sm font-semibold text-gray-700">
                        JD
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h5 class="font-semibold text-gray-900">John Doe</h5>
                            <span class="text-sm text-gray-500">2 days ago</span>
                        </div>
                        <p class="text-gray-700 mb-3">
                            This is exactly what I needed! I've been struggling with consistent cuts, and the pinch grip technique you described made such a difference. Thank you for the detailed explanation.
                        </p>
                        <div class="flex items-center space-x-4 text-sm">
                            <button class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                </svg>
                                <span>8</span>
                            </button>
                            <button class="text-gray-500 hover:text-brand-purple">Reply</button>
                        </div>

                        <!-- Reply -->
                        <div class="mt-4 ml-6 pl-4 border-l-2 border-gray-200">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-brand-purple text-white flex items-center justify-center text-xs font-semibold">
                                    CN
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h6 class="font-semibold text-gray-900 text-sm">Chef Naya</h6>
                                        <span class="text-xs text-brand-purple">Author</span>
                                        <span class="text-xs text-gray-500">1 day ago</span>
                                    </div>
                                    <p class="text-gray-700 text-sm">
                                        So glad to hear it helped, John! The pinch grip really is a game-changer. Keep practicing and you'll see your speed improve naturally.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comment 2 -->
            <div class="border-b border-gray-200 pb-6">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 bg-gray-300 flex items-center justify-center text-sm font-semibold text-gray-700">
                        SM
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h5 class="font-semibold text-gray-900">Sarah Martinez</h5>
                            <span class="text-sm text-gray-500">3 days ago</span>
                        </div>
                        <p class="text-gray-700 mb-3">
                            Could you do a follow-up post on knife maintenance? I'd love to learn more about keeping them sharp and proper storage techniques.
                        </p>
                        <div class="flex items-center space-x-4 text-sm">
                            <button class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                </svg>
                                <span>12</span>
                            </button>
                            <button class="text-gray-500 hover:text-brand-purple">Reply</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comment 3 -->
            <div class="border-b border-gray-200 pb-6">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 bg-gray-300 flex items-center justify-center text-sm font-semibold text-gray-700">
                        MK
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h5 class="font-semibold text-gray-900">Mike Kim</h5>
                            <span class="text-sm text-gray-500">4 days ago</span>
                        </div>
                        <p class="text-gray-700 mb-3">
                            Great article! I've been cooking for years but never realized I was holding my knife wrong. The difference in control is amazing.
                        </p>
                        <div class="flex items-center space-x-4 text-sm">
                            <button class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                </svg>
                                <span>5</span>
                            </button>
                            <button class="text-gray-500 hover:text-brand-purple">Reply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Load More Comments -->
        <div class="text-center mt-8">
            <button class="px-6 py-2 border border-gray-300 text-gray-700 hover:border-brand-purple hover:text-brand-purple transition-colors">
                Load More Comments
            </button>
        </div>
    </div>

    <!-- Related Posts -->
    <div class="mt-12">
        <h3 class="text-2xl font-playfair font-semibold text-gray-900 mb-6">Related Articles</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 border border-gray-200">
                <img src="https://images.unsplash.com/photo-1556909114-4f5ba7c3bc1f?w=400&h=200&fit=crop&crop=center" 
                     alt="Advanced sauce making" 
                     class="w-full h-32 object-cover mb-4">
                <div class="text-xs text-gray-500 mb-2">
                    <span class="brand-purple">Culinary Techniques</span> • 3 Apr 2025
                </div>
                <h4 class="font-semibold text-gray-900 mb-2">Advanced Sauce Making</h4>
                <p class="text-sm text-gray-600 mb-3">Master the art of creating rich, complex sauces that will transform your dishes.</p>
                <a href="#" class="text-sm font-medium hover:text-brand-purple">Read post →</a>
            </div>

            <div class="bg-white p-6 border border-gray-200">
                <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400&h=200&fit=crop&crop=center" 
                     alt="Balancing flavor and health" 
                     class="w-full h-32 object-cover mb-4">
                <div class="text-xs text-gray-500 mb-2">
                    <span class="brand-purple">Nutrition Tips</span> • 10 Apr 2025
                </div>
                <h4 class="font-semibold text-gray-900 mb-2">Balancing Flavor & Health</h4>
                <p class="text-sm text-gray-600 mb-3">Learn how to create flavorful dishes while maintaining nutritional integrity.</p>
                <a href="#" class="text-sm font-medium hover:text-brand-purple">Read post →</a>
            </div>
        </div>
    </div>


    <!-- Call to Action -->
    <div class="mt-12 text-center p-8 bg-gradient-brand text-white">
        <h3 class="text-2xl font-playfair font-semibold mb-4">Ready to Master Your Knife Skills?</h3>
        <p class="mb-6">Join our hands-on knife skills workshop and learn from professional chefs.</p>
        <button class="px-6 py-3 bg-white text-gray-900 font-medium hover:bg-gray-100 transition-colors">
            Enroll Now
        </button>
    </div>
</article>


@endsection