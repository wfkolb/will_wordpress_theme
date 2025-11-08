<?php
/**
 * Theme Functions
 */

// Theme Setup
function wills_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Register navigation menu
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'wills-theme'),
    ));
}
add_action('after_setup_theme', 'wills_theme_setup');

// Enqueue styles and scripts
function wills_theme_scripts() {
    wp_enqueue_style('wills-theme-style', get_stylesheet_uri());
    wp_enqueue_script('wills-theme-script', get_template_directory_uri() . '/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'wills_theme_scripts');

// Register widget areas
function wills_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'wills-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'wills-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'wills_theme_widgets_init');

// Random tagline function
function wills_random_tagline() {
    $taglines = array(
        "Material Instances are for weak PCs",
        "Gimp > Photoshop",
        "Blender Shaders are peak PBR",
        "Unreal 5 has MIDI out if you try hard enough",
        "80bpm = cruising, 120bpm = Jamming",
        "Sounds different on soundcloud",
        "C++: Blueprints but harder",
        "19000 polys is game ready if you try hard enough",
        "Git LFS is great until you need to work with someone else",
        "All of my git repos are locally hosted",
        "Java Swing was peak graphic design",
        "Low pass filter all timing mis-matches",
        "Vibe coding is more extreme programming than Agile",
        "Waterfall is pretty great by yourself",
        "Use Rust and force yourself to multi-thread",
        "Substance painter only works if your meshes aren't horrible",
        "Metallic = 1.0, Roughness = 1.0",
        "You can't be laid off from a job you invented yourself",
        "Steamworks rarley does",
        "Working on my 2nd VAC Ban",
        "Arduinos were cool the same way light up shoes were cool",
        "I was a beta tester for COD World at War",
        "Vibe code punch cards",
        "Gaussian blur to make my horrible brush strokes go away",
        "Godot of my way",
        "EXTRUDE BEFORE SUBDIVIDE",
        "All Ableton Instruments are children of operator",
        "Snare on 2 and 4, kick on 1 and 3, eight note high hats",
        "C Major is the first and last scale I will learn",
        "Well it runs fine on my 4090...",
        "Most of the game is inside of Niagara particles",
        "Believe the Hype",
        "Don't Believe the Hype",
        "Be aware of the Hype",
        "Vibe code the planet",
        "If left mouse, then shoot",
        "Blueprints Dont have segfaults",
        "Make noisy sine with Operator -> LPF -> Tie Cutoff Freq to LFO",
        "Good at making todo lists, bad at clearing the todo list",
        "Quit your 9-5. Make VST Plugins",
        "DAWs cost $500-$1000 but asio drivers are free",
        "If you can do it on windows you can do it everywhere",
        "ChatGPT is my co-pilot",
        "Hire Me to do computer shenanigans",
        "Only use monitor speakers when mastering",
        "Quantize my car, randomize my head",
        "Raytracing lets me ignore color pallets",
        "Reverb is the best equalization",
        "Gotta make it run on TempleOS",
        "Two layered 808s makes a 1616",
        "Unity is XNAs annoying little cousin",
        "Monodevelop my soul",
        "The more power I use the better I'm doing - All AI Developers",
        "The Admiral Ackbar of game development",
        "Well it runs on my pc..",
        "A 4090 is a great reason not to optimize",
        "Zip up the .exe and send it to me",
        "Skimming tutorials and missing details since 1993",
        "Ventrillo > Discord",
        "Ventrillo > Slack",
        "Ventrillo > Teams",
        "ESEA: Counter-Strike participant",
        "A VR Pacific Rim game will heal the planet",
        "Linker errors means it still built.",
        "Unit tests that just call the function",
        "Talk about EagleCad without ever opening it",
        "Played Doom3 before Doom1 or 2",
        "Everything is pixel art",
        "MMOs are just slow ARPGs",
        "Green = low-tech, blue = high-tech",
        "I commit with carriage returns",
        "USB -> JTAG -> UART -> JTAG -> USB",
        "My makefiles generate my conan commands",
        "Bython > python",
        "Second person games: No control only verbal influence",
        "Shade Smooth > Mark Sharp",
        "Everything is pythonic if it runs in python",
        "Ada lets me use 2 as my first index",
        "<div>Look pretty </div>",
        "A 440hz lfo is no longer an lfo",
        "All meshes skeletal meshes if you plan ahead",
        "$700 computer $1500 desk chair",
        "Year 2 I'm using a folding table as a desk",
        "10g down 1mb up",
        "A 2048x1x1 neural net is a rms level meter",
        "The original NaN Man",
        "KVM Switches are for the weak",
        "'Let me be your chat bot'",
        "'Claude Or Gemini?'- First Question on my Hinge profile"
    );

    // Return a random tagline
    return $taglines[array_rand($taglines)];
}
