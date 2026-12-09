<?php
/**
 * Template Name: Contact & Custom Enquiry
 * Template Post Type: page
 */

get_header();

$creations_url = get_post_type_archive_link('fw_product');
$admin_email   = get_option('admin_email');
?>

<main class="fw-contact-page">

    <!-- Hero -->
    <section class="contact-hero">
        <div class="container">
            <div class="contact-hero__content">
                <span class="contact-eyebrow">LET'S CREATE SOMETHING SPECIAL</span>
                <h1>Have an Idea? <span>Let's Make It Special.</span></h1>
                <p>
                    Looking for personalised gift hampers, creative packaging,
                    paper crafts or decorations? Tell us about your idea.
                    We'll discuss your requirements and help bring them to life.
                </p>
                <a href="#custom-enquiry-form" class="btn btn-contact-primary">
                    Discuss Your Requirement <span>↘</span>
                </a>
            </div>

            <div class="contact-hero__decoration" aria-hidden="true">
                <span class="contact-hero__circle"></span>
                <span class="contact-hero__star">✳</span>
                <span class="contact-hero__label">Made with creativity<br>and care</span>
            </div>
        </div>
    </section>

    <!-- Contact information -->
    <section class="contact-information">
        <div class="container">
            <div class="contact-information__grid">

                <div class="contact-info-card">
                    <span class="contact-info-card__icon">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <div>
                        <h3>Email Us</h3>
                        <a href="mailto:<?php echo esc_attr($admin_email); ?>">
                            <?php echo esc_html($admin_email); ?>
                        </a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <span class="contact-info-card__icon">
                        <i class="bi bi-whatsapp"></i>
                    </span>
                    <div>
                        <h3>WhatsApp Enquiry</h3>
                        <p>Discuss your ideas directly with us.</p>
                        <!-- Replace the number with your business WhatsApp number. -->
                        <a href="https://wa.me/91XXXXXXXXXX"
                           target="_blank" rel="noopener noreferrer">
                            Start a Conversation
                        </a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <span class="contact-info-card__icon">
                        <i class="bi bi-palette"></i>
                    </span>
                    <div>
                        <h3>Custom Creations</h3>
                        <p>Every order is discussed according to your needs.</p>
                        <?php if ($creations_url) : ?>
                            <a href="<?php echo esc_url($creations_url); ?>">
                                Explore Our Creations
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Custom enquiry form -->
    <section class="custom-enquiry-section" id="custom-enquiry-form">
        <div class="container">
            <div class="custom-enquiry-layout">

                <div class="custom-enquiry-intro">
                    <span class="contact-eyebrow">CUSTOM ORDER ENQUIRY</span>
                    <h2>Tell Us What You're <span>Imagining.</span></h2>
                    <p>
                        Share a few details about your requirement. The more
                        information you provide, the better we can understand
                        your idea and suggest a suitable solution.
                    </p>

                    <div class="enquiry-promise">
                        <div class="enquiry-promise__item">
                            <span>01</span>
                            <div>
                                <strong>Share your idea</strong>
                                <p>Tell us what you have in mind.</p>
                            </div>
                        </div>
                        <div class="enquiry-promise__item">
                            <span>02</span>
                            <div>
                                <strong>Discuss the details</strong>
                                <p>We'll review your requirements.</p>
                            </div>
                        </div>
                        <div class="enquiry-promise__item">
                            <span>03</span>
                            <div>
                                <strong>Plan your creation</strong>
                                <p>We'll discuss pricing and timelines.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="custom-enquiry-form-wrap">

                    <?php if (isset($_GET['enquiry'])) : ?>
                        <?php if ('success' === sanitize_key(wp_unslash($_GET['enquiry']))) : ?>
                            <div class="form-notice form-notice--success" role="status">
                                <strong>Thank you for your enquiry!</strong>
                                <p>Your details have been submitted. We'll get in touch with you.</p>
                            </div>
                        <?php elseif ('error' === sanitize_key(wp_unslash($_GET['enquiry']))) : ?>
                            <div class="form-notice form-notice--error" role="alert">
                                <strong>We couldn't send your enquiry.</strong>
                                <p>Please check your details and try again.</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form class="custom-enquiry-form"
                          action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                          method="post">

                        <input type="hidden" name="action" value="fw_submit_custom_enquiry">
                        <input type="hidden" name="redirect_to"
                               value="<?php echo esc_url(get_permalink()); ?>">

                        <?php wp_nonce_field('fw_custom_enquiry', 'fw_enquiry_nonce'); ?>

                        <!-- Honeypot field: genuine visitors should leave this empty. -->
                        <div class="form-honeypot" aria-hidden="true">
                            <label for="fw-website">Website</label>
                            <input type="text" id="fw-website" name="website"
                                   tabindex="-1" autocomplete="off">
                        </div>

                        <div class="form-section-heading">
                            <span>01</span>
                            <div>
                                <h3>Your Contact Details</h3>
                                <p>How can we reach you?</p>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-field">
                                <label for="customer-name">Full Name <span>*</span></label>
                                <input type="text" id="customer-name" name="customer_name"
                                       placeholder="Enter your full name"
                                       maxlength="100" required autocomplete="name">
                            </div>

                            <div class="form-field">
                                <label for="customer-email">Email Address <span>*</span></label>
                                <input type="email" id="customer-email" name="customer_email"
                                       placeholder="you@example.com"
                                       maxlength="150" required autocomplete="email">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-field">
                                <label for="customer-phone">Mobile Number <span>*</span></label>
                                <input type="tel" id="customer-phone" name="customer_phone"
                                       placeholder="Enter your mobile number"
                                       maxlength="20" required autocomplete="tel">
                            </div>

                            <div class="form-field">
                                <label for="customer-city">City / Location</label>
                                <input type="text" id="customer-city" name="customer_city"
                                       placeholder="Your city and area"
                                       maxlength="120" autocomplete="address-level2">
                            </div>
                        </div>

                        <div class="form-section-heading">
                            <span>02</span>
                            <div>
                                <h3>Your Custom Requirement</h3>
                                <p>What would you like us to create?</p>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-field">
                                <label for="requirement-type">Type of Creation <span>*</span></label>
                                <select id="requirement-type" name="requirement_type" required>
                                    <option value="">Select a category</option>
                                    <option value="Gift Hampers">Gift Hampers</option>
                                    <option value="Paper Crafts and Envelopes">Paper Crafts & Envelopes</option>
                                    <option value="Creative Gift Packaging">Creative Gift Packaging</option>
                                    <option value="Birthday Decorations">Birthday Decorations</option>
                                    <option value="Festive Decorations">Festive Decorations</option>
                                    <option value="Return Gifts">Return Gifts</option>
                                    <option value="Wedding and Event Creations">Wedding & Event Creations</option>
                                    <option value="Other Custom Requirement">Other Custom Requirement</option>
                                </select>
                            </div>

                            <div class="form-field">
                                <label for="occasion">Occasion</label>
                                <select id="occasion" name="occasion">
                                    <option value="">Select an occasion</option>
                                    <option value="Birthday">Birthday</option>
                                    <option value="Wedding">Wedding</option>
                                    <option value="Anniversary">Anniversary</option>
                                    <option value="Festival">Festival</option>
                                    <option value="Baby Shower">Baby Shower</option>
                                    <option value="Corporate Gifting">Corporate Gifting</option>
                                    <option value="Housewarming">Housewarming</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-field">
                                <label for="quantity">Approximate Quantity</label>
                                <input type="number" id="quantity" name="quantity"
                                       min="1" max="100000" placeholder="e.g. 25">
                            </div>

                            <div class="form-field">
                                <label for="required-date">Required By</label>
                                <input type="date" id="required-date" name="required_date"
                                       min="<?php echo esc_attr(wp_date('Y-m-d')); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-field">
                                <label for="budget">Approximate Budget</label>
                                <select id="budget" name="budget">
                                    <option value="">Select your budget</option>
                                    <option value="Below ₹1,000">Below ₹1,000</option>
                                    <option value="₹1,000 – ₹3,000">₹1,000 – ₹3,000</option>
                                    <option value="₹3,000 – ₹5,000">₹3,000 – ₹5,000</option>
                                    <option value="₹5,000 – ₹10,000">₹5,000 – ₹10,000</option>
                                    <option value="₹10,000 – ₹25,000">₹10,000 – ₹25,000</option>
                                    <option value="Above ₹25,000">Above ₹25,000</option>
                                    <option value="Need a suggestion">Need a suggestion</option>
                                </select>
                            </div>

                            <div class="form-field">
                                <label for="preferred-contact">Preferred Contact Method</label>
                                <select id="preferred-contact" name="preferred_contact">
                                    <option value="Phone Call">Phone Call</option>
                                    <option value="WhatsApp">WhatsApp</option>
                                    <option value="Email">Email</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="design-reference">Design Reference / Inspiration Link</label>
                            <input type="url" id="design-reference" name="design_reference"
                                   placeholder="https://example.com/design"
                                   maxlength="500">
                            <small>Optional: Share a link to an example or design you like.</small>
                        </div>

                        <div class="form-field">
                            <label for="requirement-details">Describe Your Requirement <span>*</span></label>
                            <textarea id="requirement-details" name="requirement_details"
                                      rows="6" minlength="10" maxlength="5000"
                                      placeholder="Describe your idea, preferred colours, design, size, personalisation, packaging or any special instructions..."
                                      required></textarea>
                        </div>

                        <div class="form-field form-field--checkbox">
                            <label>
                                <input type="checkbox" name="customer_consent" value="yes" required>
                                <span>I agree to be contacted about this enquiry. <strong>*</strong></span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-submit-enquiry">
                            Send Custom Enquiry <span>↗</span>
                        </button>

                        <p class="form-privacy-note">
                            Your details will be used only to respond to your enquiry.
                        </p>

                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section class="contact-bottom-cta">
        <div class="container">
            <div>
                <span class="contact-eyebrow">A LITTLE IDEA CAN BECOME SOMETHING BEAUTIFUL</span>
                <h2>Let's Make Your Occasion More Memorable.</h2>
            </div>
            <?php if ($creations_url) : ?>
                <a href="<?php echo esc_url($creations_url); ?>" class="btn btn-contact-light">
                    Explore Our Creations <span>↗</span>
                </a>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
