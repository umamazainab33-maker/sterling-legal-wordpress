<?php
// Enqueue Parent + Child Styles
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('parent-style', get_template_directory_uri().'/style.css');
    wp_enqueue_style('child-style', get_stylesheet_uri(), ['parent-style']);
});

// CUSTOM HOOK 1: Top Bar Before Header
add_action('sterling_before_header', function(){
    echo '<div style="background:#C9A24B;color:#0F2A44;text-align:center;padding:8px;font-weight:bold;font-size:14px;">Free First Consultation - Call: +92 300 1234567 | Mon - Sat: 9am - 6pm</div>';
});
add_action('wp_body_open', function(){ do_action('sterling_before_header'); });

// CUSTOM HOOK 2: CTA After Footer
add_action('sterling_after_footer', function(){
    if(!is_page('contact-us')){
        echo '<div style="background:#0F2A44;color:#fff;text-align:center;padding:40px;"><h2 style="color:#fff;">Need Legal Advice?</h2><p>Book your free 30-minute consultation today.</p><a href="/contact-us" style="background:#C9A24B;color:#0F2A44;padding:12px 25px;border-radius:6px;text-decoration:none;font-weight:bold;">Book Consultation</a></div>';
    }
});
add_action('wp_footer', function(){ do_action('sterling_after_footer'); });

// CUSTOM POST TYPE: Case Studies
function sterling_register_case_studies(){
    register_post_type('case_study', [
        'labels' => ['name'=>'Case Studies','singular_name'=>'Case Study','add_new'=>'Add New Case Study'],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug'=>'case-studies'],
        'menu_icon' => 'dashicons-briefcase',
        'supports' => ['title','editor','thumbnail','excerpt'],
        'show_in_rest' => true,
    ]);
}
add_action('init','sterling_register_case_studies');

// CUSTOM FIELDS for Case Studies
function sterling_case_meta_boxes(){
    add_meta_box('case_details','Case Details', function($post){
        $client = get_post_meta($post->ID,'_case_client',true);
        $category = get_post_meta($post->ID,'_case_category',true);
        $result = get_post_meta($post->ID,'_case_result',true);
        $duration = get_post_meta($post->ID,'_case_duration',true);
        echo '<p>Client Type: <input type="text" name="case_client" value="'.esc_attr($client).'" style="width:100%"></p>';
        echo '<p>Category: <select name="case_category" style="width:100%"><option '.selected($category,'Corporate',false).'>Corporate</option><option '.selected($category,'Property',false).'>Property</option><option '.selected($category,'Business',false).'>Business</option><option '.selected($category,'Tax',false).'>Tax</option></select></p>';
        echo '<p>Result: <input type="text" name="case_result" value="'.esc_attr($result).'" placeholder="e.g. Case Won - Rs. 5M Recovered" style="width:100%"></p>';
        echo '<p>Duration: <input type="text" name="case_duration" value="'.esc_attr($duration).'" placeholder="e.g. 4 Months" style="width:100%"></p>';
    },'case_study');
}
add_action('add_meta_boxes','sterling_case_meta_boxes');

add_action('save_post', function($post_id){
    if(isset($_POST['case_client'])) update_post_meta($post_id,'_case_client',sanitize_text_field($_POST['case_client']));
    if(isset($_POST['case_category'])) update_post_meta($post_id,'_case_category',sanitize_text_field($_POST['case_category']));
    if(isset($_POST['case_result'])) update_post_meta($post_id,'_case_result',sanitize_text_field($_POST['case_result']));
    if(isset($_POST['case_duration'])) update_post_meta($post_id,'_case_duration',sanitize_text_field($_POST['case_duration']));
});