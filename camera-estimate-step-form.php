<?php
/* ==============================
   START SESSION
============================== */
add_action('init', function () {
    if (!session_id()) {
        session_start();
    }
});

/* ==============================
   SHORTCODE: FORM
============================== */
add_shortcode('camera_estimator', function () {
ob_start(); ?>

<div class="estimator-wrapper">
    <div class="estimator-card">

        <div class="step-indicator">
            <span class="step-number">Step 1</span>
            <span class="step-title">Situatie</span>
        </div>

        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>

        <form id="camera-estimator-form">

            <!-- STEP 1 -->
            <div class="step active">
                <h2>Wat wilt u beveiligen?</h2>
                <div class="options">
                    <label class="option">
                        <input type="radio" name="security_type" value="Woning" required>
                        <span>Woning</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="security_type" value="Bedrijf">
                        <span>Bedrijf</span>
                    </label>
                </div>
                <div class="btn-row">
                    <button type="button" class="next btn-primary">Volgende</button>
                </div>
            </div>

            <!-- STEP 2 -->
            <div class="step">
                <h2>Waar wilt u camera's plaatsen?</h2>
                <div class="options">
                    <label class="option">
                        <input type="radio" name="placement" value="Binnen" required>
                        <span>Binnen</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="placement" value="Binnen en buiten">
                        <span>Binnen en buiten</span>
                    </label>
                </div>
                <div class="btn-row">
                    <button type="button" class="prev btn-light">Terug</button>
                    <button type="button" class="next btn-primary">Volgende</button>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="step">
                <h2>Hoeveel camera's verwacht u nodig te hebben?</h2>
                <div class="options">
                    <label class="option">
                        <input type="radio" name="cameras" value="2" required>
                        <span>2 camera's</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="cameras" value="4">
                        <span>4 camera's</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="cameras" value="6">
                        <span>6 camera's</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="cameras" value="8">
                        <span>8+ camera's</span>
                    </label>
                </div>
                <div class="btn-row">
                    <button type="button" class="prev btn-light">Terug</button>
                    <button type="button" class="next btn-primary">Volgende</button>
                </div>
            </div>


            <!-- STEP 4 -->
            <div class="step">
                <h2>Hoe lang wilt u camerabeelden kunnen terugkijken?</h2>
                <div class="options">
                    <label class="option">
                        <input type="radio" name="storage" value="14" required>
                        <span>+14 dagen (inbegrepen)</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="storage" value="30">
                        <span>+30 dagen</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="storage" value="60">
                        <span>+60 dagen</span>
                    </label>
                </div>
                <div class="btn-row">
                    <button type="button" class="prev btn-light">Terug</button>
                    <button type="button" class="next btn-primary">Volgende</button>
                </div>
            </div>


            <!-- STEP 5 -->
            <div class="step">
                <h2>Wilt u direct een prijsindicatie of eerst advies?</h2>
                <div class="options">
                    <label class="option">
                        <input type="radio" name="advice" value="Prijsindicatie" required>
                        <span>Prijsindicatie</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="advice" value="Advies gewenst">
                        <span>Advies gewenst</span>
                    </label>
                </div>
                <div class="btn-row">
                    <button type="button" class="prev btn-light">Terug</button>
                    <button type="button" class="next btn-primary">Volgende</button>
                </div>
            </div>

            <!-- STEP 6 -->
            <div class="step">
                <h2>Contactgegevens</h2>
                <input type="text" name="name" placeholder="Naam" required>
                <input type="email" name="email" placeholder="E-mailadres" required>
                <input type="text" name="phone" placeholder="Telefoonnummer" required>
                <input type="text" name="postcode" placeholder="Postcode" required>
                <textarea name="comments" placeholder="Opmerkingen (optioneel)"></textarea>

                <div class="btn-row">
                    <button type="button" class="prev btn-light">Terug</button>
                    <button type="submit" class="btn-primary">Ontvang prijsindicatie</button>
                </div>
            </div>


        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){

    const steps = document.querySelectorAll(".step");
    const stepTitles = [
        "Situatie",
        "Plaatsing",
        "Aantal camera’s",
        "Opslag",
        "Advies",
        "Contactgegevens"
    ];

    const stepNumberEl = document.querySelector(".step-number");
    const stepTitleEl = document.querySelector(".step-title");

    const progressFill = document.querySelector(".progress-fill");
    
    let current = 0;

    function updateProgress(){
        let percent = ((current+1)/steps.length)*100;
        progressFill.style.width = percent + "%";

        stepNumberEl.textContent = "Step " + (current + 1);
        stepTitleEl.textContent = stepTitles[current];
    }


    updateProgress();

    // document.querySelectorAll(".next").forEach(btn=>{
    //     btn.addEventListener("click", ()=>{
    //         steps[current].classList.remove("active");
    //         current++;
    //         steps[current].classList.add("active");
    //         updateProgress();
    //     });
    // });

    document.querySelectorAll(".next").forEach(btn=>{
        btn.addEventListener("click", ()=>{

            const currentStep = steps[current];
            const requiredInputs = currentStep.querySelectorAll("input[required]");

            let valid = true;

            requiredInputs.forEach(input=>{
                if(input.type === "radio"){
                    const name = input.name;
                    if(!currentStep.querySelector(`input[name="${name}"]:checked`)){
                        valid = false;
                    }
                } else {
                    if(!input.value.trim()){
                        valid = false;
                    }
                }
            });

            if(!valid){
                alert("Gelieve alle verplichte velden in te vullen.");
                return;
            }

            steps[current].classList.remove("active");
            current++;
            steps[current].classList.add("active");
            updateProgress();
        });
    });

    document.querySelectorAll(".prev").forEach(btn=>{
        btn.addEventListener("click", ()=>{
            steps[current].classList.remove("active");
            current--;
            steps[current].classList.add("active");
            updateProgress();
        });
    });

    /* ===============================
       AJAX SUBMIT + REDIRECT
    =============================== */

    document.getElementById("camera-estimator-form").addEventListener("submit", function(e){

        e.preventDefault(); // VERY IMPORTANT

        const formData = new FormData(this);
        formData.append("action", "calculate_camera_price");

        fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success){
                window.location.href = "<?php echo site_url('/test-summery/'); ?>";
            }
        });

    });

});


</script>


<style>
    /* =========================
        ESTIMATOR FORM ONLY
    ========================= */

    .estimator-wrapper .step-indicator{
        text-align:center;
        margin-bottom:15px;
    }

    .estimator-wrapper .step-number{
        display:block;
        font-size:14px;
        color:#777;
        margin-bottom:4px;
    }

    .estimator-wrapper .step-title{
        font-size:18px;
        font-weight:600;
    }

    .estimator-wrapper{
        display:flex;
        justify-content:center;
        align-items:center;
        padding:40px 20px;
    }

    .estimator-wrapper .estimator-card{
        width:100%;
        max-width:650px;
        background:#ffffff;
        padding:40px;
        border-radius:20px;
        box-shadow:0 20px 60px rgba(0,0,0,0.08);
    }

    .estimator-wrapper .progress-bar{
        height:6px;
        background:#eee;
        border-radius:10px;
        margin-bottom:30px;
        overflow:hidden;
    }

    .estimator-wrapper .progress-fill{
        height:100%;
        width:0%;
        background:linear-gradient(90deg,#0d6efd,#00c6ff);
        transition:0.4s ease;
    }

    .estimator-wrapper .step{
        display:none;
    }

    .estimator-wrapper .step.active{
        display:block;
    }

    .estimator-wrapper h2{
        margin-bottom:25px;
        font-size:22px;
        font-weight:600;
    }

    .estimator-wrapper .options{
        display:flex;
        flex-direction:column;
        gap:15px;
    }

    .estimator-wrapper .option{
        background:#f7f9fc;
        padding:15px;
        border-radius:12px;
        cursor:pointer;
        border:2px solid transparent;
        transition:0.3s;
    }

    .estimator-wrapper .option input{
        display:none;
    }

    .estimator-wrapper .option:has(input:checked) {
        border-color: #0d6efd;
        background: #eef4ff;
    }
    
    .estimator-wrapper .option:hover{
        background:#eef4ff;
    }

    .estimator-wrapper .option input:checked + span{
        font-weight:600;
    }

    .estimator-wrapper input[type="text"],
    .estimator-wrapper input[type="email"],
    .estimator-wrapper textarea{
        width:100%;
        padding:14px;
        margin-bottom:15px;
        border-radius:10px;
        border:1px solid #ddd;
        font-size:15px;
    }

    .estimator-wrapper .btn-row{
        display:flex;
        justify-content:space-between;
        gap:10px;
        margin-top: 20px;
    }

    .estimator-wrapper button{
        padding:12px 20px;
        border-radius:10px;
        border:none;
        cursor:pointer;
        font-weight:600;
    }

    .estimator-wrapper .btn-primary{
        background:linear-gradient(90deg,#0d6efd,#00c6ff);
        color:#fff;
    }

    .estimator-wrapper .btn-light{
        background:#f1f1f1;        
    }

</style>

<?php
return ob_get_clean();
});


/* ==============================
   AJAX PRICE LOGIC
============================== */
add_action('wp_ajax_nopriv_calculate_camera_price', 'calculate_camera_price');
add_action('wp_ajax_calculate_camera_price', 'calculate_camera_price');

function calculate_camera_price(){

    if (
        empty($_POST['security_type']) ||
        empty($_POST['placement']) ||
        empty($_POST['cameras']) ||
        empty($_POST['storage']) ||
        empty($_POST['advice']) ||
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['phone']) ||
        empty($_POST['postcode'])
    ) {
        wp_send_json_error(['message' => 'Required fields missing']);
    }

    $cameras  = $_POST['cameras'];
    $storage  = $_POST['storage'];
    $placement = $_POST['placement'];
    $advice   = $_POST['advice'];

    $name  = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $postcode = sanitize_text_field($_POST['postcode']);
    $comments = sanitize_textarea_field($_POST['comments']);

    /* ==============================
       CAMERA PRICE RANGE
    ============================== */

    switch($cameras){
        case "2":
            $camera_min = 1400;
            $camera_max = 1800;
        break;

        case "4":
            $camera_min = 1800;
            $camera_max = 2300;
        break;

        case "6":
            $camera_min = 2300;
            $camera_max = 3000;
        break;

        default: // 8+
            $camera_min = 3000;
            $camera_max = 4000;
        break;
    }

    /* ==============================
       STORAGE PRICE RANGE
    ============================== */

    switch($storage){
        case "14":
            $storage_min = 0;
            $storage_max = 0;
        break;

        case "30":
            $storage_min = 150;
            $storage_max = 250;
        break;

        case "60":
            $storage_min = 300;
            $storage_max = 450;
        break;
    }

    /* ==============================
       LOGIC RULES
    ============================== */

    if($placement == "Binnen en buiten"){
        $camera_min = $camera_max - 200;
    }

    if($advice == "Advies gewenst"){
        $camera_min = $camera_max - 100;
    }

    /* ==============================
       TOTAL RANGE
    ============================== */

    $total_min = $camera_min + $storage_min;
    $total_max = $camera_max + $storage_max;

    $price_range = "€" . number_format($total_min,0,",",".") .
                   " - €" .
                   number_format($total_max,0,",",".");

    $_SESSION['camera_estimate'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'postcode' => $postcode,
        'comments' => $comments,
        'price' => $price_range,
        'camera_min' => $camera_min,
        'camera_max' => $camera_max,
        'storage_min' => $storage_min,
        'storage_max' => $storage_max,
        'total_min' => $total_min,
        'total_max' => $total_max,
        'summary' => $_POST
    ];

    $headers = array('Content-Type: text/html; charset=UTF-8');
    /* ==============================
    EMAIL (HTML DESIGN)
    ============================== */

    // $admin_email = get_option('admin_email');
    $admin_email = "mdshakiburrahman448@gmail.com";

    $camera_range = "€" . number_format($camera_min,0,",",".") . 
                    " - €" . number_format($camera_max,0,",",".");

    $storage_range = "€" . number_format($storage_min,0,",",".") . 
                    " - €" . number_format($storage_max,0,",",".");

    $total_range = "€" . number_format($total_min,0,",",".") . 
                " - €" . number_format($total_max,0,",",".");

    $headers = array('Content-Type: text/html; charset=UTF-8');

    /* ==============================
    EMAIL TEMPLATE (MATCH SUMMARY UI)
    ============================== */

    $email_template = '
    <div style="font-family:Arial,sans-serif;background:#f4f6f9;padding:40px 20px;">
        <div style="max-width:700px;margin:0 auto;background:#ffffff;
            padding:40px;border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,0.08);">

            <h2 style="text-align:center;margin-bottom:25px;">
                Prijsindicatie Camerabeveiliging
            </h2>

            <div style="font-size:30px;font-weight:700;
                color:#0d6efd;background:#eef4ff;
                padding:20px;border-radius:15px;
                text-align:center;margin-bottom:30px;">
                '.$total_range.'
            </div>

            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;border-collapse:collapse;">
                <tr>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;color:#555;">
                        Camera prijs
                    </td>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;text-align:right;font-weight:600;">
                        '.$camera_range.'
                    </td>
                </tr>

                <tr>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;color:#555;">
                        Storage prijs
                    </td>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;text-align:right;font-weight:600;">
                        '.$storage_range.'
                    </td>
                </tr>

                <tr>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;color:#555;">
                        Plaatsing
                    </td>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;text-align:right;font-weight:600;">
                        '.$placement.'
                    </td>
                </tr>

                <tr>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;color:#555;">
                        Aantal camera\'s
                    </td>
                    <td style="padding:12px 0;border-bottom:1px solid #eee;text-align:right;font-weight:600;">
                        '.$cameras.'
                    </td>
                </tr>
            </table>


            <h3 style="margin-top:30px;margin-bottom:10px;">Contactgegevens</h3>

            <p style="margin:5px 0;"><strong>Naam:</strong> '.$name.'</p>
            <p style="margin:5px 0;"><strong>Email:</strong> '.$email.'</p>
            <p style="margin:5px 0;"><strong>Telefoon:</strong> '.$phone.'</p>
            <p style="margin:5px 0;"><strong>Postcode:</strong> '.$postcode.'</p>
            <p style="margin:5px 0;"><strong>Opmerkingen:</strong> '.$comments.'</p>

        </div>
    </div>
    ';

    /* ==============================
    SEND TO ADMIN
    ============================== */

    wp_mail($admin_email, "Nieuwe prijsindicatie aanvraag", $email_template, $headers);

    /* ==============================
    SEND TO CUSTOMER
    ============================== */

    wp_mail($email, "Uw prijsindicatie", $email_template, $headers);


    wp_send_json_success();
}



/* ==============================
   SHORTCODE: SUMMARY
============================== */
add_shortcode('camera_estimator_summary', function(){

    if(empty($_SESSION['camera_estimate'])){
        return "<p>Geen resultaat gevonden.</p>";
    }

    $data = $_SESSION['camera_estimate'];
    $summary = $data['summary'];

    ob_start(); ?>

    <div class="estimate-result-wrapper">
        <div class="estimate-result-card">

            <h2 class="result-title">Uw prijsindicatie</h2>

            <div class="price-box">
                <?php echo $data['price']; ?>
            </div>

            <div class="result-details">
                <div class="detail-item">
                    <span>Type beveiliging</span>
                    <strong><?php echo esc_html($summary['security_type']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Plaatsing</span>
                    <strong><?php echo esc_html($summary['placement']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Aantal camera's</span>
                    <strong><?php echo esc_html($summary['cameras']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Opslag</span>
                    <strong><?php echo esc_html($summary['storage']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Advies</span>
                    <strong><?php echo esc_html($summary['advice']); ?></strong>
                </div>
            </div>

<!--             <p class="result-note">
                Dit is slechts een prijsindicatie. 
                U ontvangt binnenkort een exacte offerte per e-mail.
            </p>
 -->
<!--             <a href="<?php echo site_url(); ?>" class="result-btn">
                Terug naar homepage
            </a> -->

        </div>
    </div>

<style>
    /* =========================
        ESTIMATOR SUMMARY ONLY
    ========================= */

    .estimate-result-wrapper{
        display:flex;
        justify-content:center;
        padding:60px 20px;
    }

    .estimate-result-wrapper .estimate-result-card{
        width:100%;
        max-width:700px;
        background:#ffffff;
        padding:40px;
        border-radius:20px;
        box-shadow:0 25px 60px rgba(0,0,0,0.08);
        text-align:center;
    }

    .estimate-result-wrapper .result-title{
        font-size:28px;
        margin-bottom:25px;
    }

    .estimate-result-wrapper .price-box{
        font-size:34px;
        font-weight:700;
        color:#0d6efd;
        background:#eef4ff;
        padding:20px;
        border-radius:15px;
        margin-bottom:30px;
    }

    .estimate-result-wrapper .result-details{
        text-align:left;
        margin-bottom:25px;
    }

    .estimate-result-wrapper .detail-item{
        display:flex;
        justify-content:space-between;
        padding:12px 0;
        border-bottom:1px solid #eee;
    }

    .estimate-result-wrapper .detail-item span{
        color:#666;
    }

</style>

    <?php
    return ob_get_clean();
});

