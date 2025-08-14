<?php
/**
 * Template Name: Services Page
 *
 * This is a custom template for displaying detailed service information
 */

get_header(); ?>

<main class="main-content">
    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 3rem 2rem; text-align: center;">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <p>Comprehensive allergy and immunology services to improve your health and quality of life</p>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="services-overview" style="padding: 4rem 2rem;">
        <div class="container" style="max-width: 1200px; margin: 0 auto;">
            <h2 class="section-title">Our Comprehensive Services</h2>
            <p style="text-align: center; font-size: 1.2rem; margin-bottom: 3rem; color: #666;">
                We offer a full range of diagnostic, treatment, and management services for all types of allergies and immune system disorders.
            </p>
            
            <div class="services-grid">
                <!-- Allergy Testing -->
                <div class="service-card">
                    <div style="background: #4CAF50; width: 60px; height: 60px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">🔬</div>
                    <h3>Allergy Testing</h3>
                    <p>Comprehensive allergy testing to identify your specific triggers and develop targeted treatment plans.</p>
                    <ul style="text-align: left; margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Skin prick testing</li>
                        <li>Blood testing (RAST/ImmunoCAP)</li>
                        <li>Patch testing for contact allergies</li>
                        <li>Food allergy evaluations</li>
                        <li>Environmental allergy testing</li>
                    </ul>
                </div>

                <!-- Asthma Management -->
                <div class="service-card">
                    <div style="background: #2196F3; width: 60px; height: 60px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">💨</div>
                    <h3>Asthma Management</h3>
                    <p>Personalized asthma care including diagnosis, treatment, and long-term management strategies.</p>
                    <ul style="text-align: left; margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Spirometry and lung function testing</li>
                        <li>Asthma action plans</li>
                        <li>Medication management</li>
                        <li>Trigger identification and avoidance</li>
                        <li>Emergency care coordination</li>
                    </ul>
                </div>

                <!-- Immunotherapy -->
                <div class="service-card">
                    <div style="background: #FF9800; width: 60px; height: 60px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">💉</div>
                    <h3>Immunotherapy</h3>
                    <p>Long-term treatment to desensitize your immune system and provide lasting relief from allergies.</p>
                    <ul style="text-align: left; margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Allergy shots (subcutaneous)</li>
                        <li>Sublingual immunotherapy</li>
                        <li>Customized treatment plans</li>
                        <li>Progress monitoring</li>
                        <li>Maintenance protocols</li>
                    </ul>
                </div>

                <!-- Food Allergies -->
                <div class="service-card">
                    <div style="background: #9C27B0; width: 60px; height: 60px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">🥜</div>
                    <h3>Food Allergies</h3>
                    <p>Comprehensive evaluation and management of food allergies for all age groups.</p>
                    <ul style="text-align: left; margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Food allergy testing</li>
                        <li>Oral food challenges</li>
                        <li>Dietary guidance</li>
                        <li>Emergency action plans</li>
                        <li>Family education</li>
                    </ul>
                </div>

                <!-- Eczema Treatment -->
                <div class="service-card">
                    <div style="background: #795548; width: 60px; height: 60px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">🩹</div>
                    <h3>Eczema Treatment</h3>
                    <p>Specialized care for atopic dermatitis and other inflammatory skin conditions.</p>
                    <ul style="text-align: left; margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Skin condition evaluation</li>
                        <li>Topical treatment plans</li>
                        <li>Trigger identification</li>
                        <li>Skin care education</li>
                        <li>Follow-up care</li>
                    </ul>
                </div>

                <!-- Immunodeficiency -->
                <div class="service-card">
                    <div style="background: #607D8B; width: 60px; height: 60px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">🛡️</div>
                    <h3>Immunodeficiency</h3>
                    <p>Evaluation and treatment of primary and secondary immune system disorders.</p>
                    <ul style="text-align: left; margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Immune system evaluation</li>
                        <li>Laboratory testing</li>
                        <li>Treatment protocols</li>
                        <li>Preventive care</li>
                        <li>Specialist referrals</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-us" style="background: #f8f9fa; padding: 4rem 2rem;">
        <div class="container" style="max-width: 1200px; margin: 0 auto;">
            <h2 class="section-title">Why Choose Allergysaffa?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
                <div style="text-align: center; padding: 2rem;">
                    <div style="background: #1e3c72; width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">👨‍⚕️</div>
                    <h3 style="color: #1e3c72; margin-bottom: 1rem;">Expert Team</h3>
                    <p>Board-certified allergists and immunologists with over 20 years of combined experience.</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="background: #2a5298; width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">🔬</div>
                    <h3 style="color: #2a5298; margin-bottom: 1rem;">Advanced Technology</h3>
                    <p>State-of-the-art diagnostic equipment and treatment methods for accurate results.</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="background: #4CAF50; width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">❤️</div>
                    <h3 style="color: #4CAF50; margin-bottom: 1rem;">Patient-Centered Care</h3>
                    <p>Personalized treatment plans and ongoing support to ensure the best possible outcomes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: white; padding: 4rem 2rem; text-align: center;">
        <div class="container" style="max-width: 800px; margin: 0 auto;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Ready to Get Started?</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
                Contact us today to schedule your consultation and take the first step toward better health.
            </p>
            <a href="#contact" class="cta-button" style="background: white; color: #4CAF50;">Schedule Consultation</a>
        </div>
    </section>
</main>

<?php get_footer(); ?>