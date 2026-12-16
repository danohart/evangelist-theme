<?php
/**
 * Template Name: Booking Request
 */
get_header();
?>

<main id="main-content" class="booking">
    <?php while ( have_posts() ) : the_post(); ?>
        <header class="hero booking-header">
            <div class="shell">
                <h1><?php the_title(); ?></h1>
                <p>Tell Steve about your church or event, or call <a href="tel:8122012286">812-201-2286</a>.</p>
            </div>
        </header>
        <div class="shell booking-body">
            <?php the_content(); ?>
            <p class="booking-note">Fields marked <span class="required">*</span> are required.</p>

            <form class="booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="submit_booking_request">
                <?php wp_nonce_field('booking_request_nonce', 'booking_nonce'); ?>

                <fieldset>
                    <legend>Your Information</legend>
                    <div class="booking-fields">
                        <div class="form-group booking-wide">
                            <label for="contact_name">Your Name <span class="required">*</span></label>
                            <input type="text" id="contact_name" autocomplete="name" name="contact_name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" autocomplete="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" autocomplete="tel" name="phone">
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Organization Details</legend>
                    <div class="booking-fields">
                        <div class="form-group">
                            <label for="organization">Church/Organization Name <span class="required">*</span></label>
                            <input type="text" id="organization" autocomplete="organization" name="organization" required>
                        </div>

                        <div class="form-group">
                            <label for="event_type">Type of Event <span class="required">*</span></label>
                            <select id="event_type" name="event_type" required>
                                <option value="">Select event type...</option>
                                <option value="revival">Revival Meeting</option>
                                <option value="conference">Conference</option>
                                <option value="camp">Camp Meeting</option>
                                <option value="sunday_service">Sunday Service</option>
                                <option value="special_event">Special Event</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="event_date">Preferred Date(s)</label>
                            <input type="text" id="event_date" name="event_date" placeholder="e.g., March 15–18 or flexible">
                        </div>

                        <div class="form-group">
                            <label for="location">Location (City, State)</label>
                            <input type="text" id="location" name="location">
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Additional Information</legend>
                    <div class="booking-fields">
                        <div class="form-group">
                            <label for="message">Tell us about your event</label>
                            <textarea id="message" name="message" rows="5"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="how_heard">How did you hear about Steve?</label>
                            <input type="text" id="how_heard" name="how_heard">
                        </div>
                    </div>
                </fieldset>

                <button type="submit" class="button">
                    Submit Request <span aria-hidden="true">&rarr;</span>
                </button>
            </form>
        </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
