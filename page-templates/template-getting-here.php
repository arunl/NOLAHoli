<?php
/**
 * Template Name: Getting Here
 * Directions, transit, and parking for The Plaza @ Audubon Aquarium
 *
 * @package NOLAHoli
 */

get_header();

$event_date = get_theme_mod('nolaholi_event_date', '');
$event_time = get_theme_mod('nolaholi_event_time', '');
$event_location = get_theme_mod('nolaholi_location', 'Location TBD');
$venue_address = '1 Canal Street, New Orleans, LA 70130';
$maps_query = rawurlencode('1 Canal Street, New Orleans, LA 70130');
$google_maps_url = 'https://www.google.com/maps/search/?api=1&query=' . $maps_query;
$apple_maps_url = 'https://maps.apple.com/?q=' . $maps_query;
?>

<main id="primary" class="site-main">
    <section class="hero-section" style="<?php echo nolaholi_get_hero_background_style('linear-gradient(135deg, var(--mardi-gras-purple) 0%, var(--mardi-gras-gold) 100%)'); ?>">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Getting Here</h1>
            <p class="hero-subtitle"><?php echo esc_html($event_location); ?> · 1 Canal Street</p>
            <?php if ($event_date) : ?>
            <p class="hero-subtitle"><?php echo esc_html($event_date); ?><?php echo $event_time ? ' · ' . esc_html($event_time) : ''; ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Destination -->
    <section class="content-section bg-white">
        <div class="container">
            <div class="getting-here-destination">
                <h2 class="section-title">The Plaza on the Riverfront</h2>
                <div class="section-divider"></div>
                <p class="getting-here-lead">
                    NOLA Holi gathers at <strong><?php echo esc_html($event_location); ?></strong><?php echo $event_date ? ' on ' . esc_html($event_date) : ''; ?>,
                    at the foot of Canal Street beside the Audubon Aquarium and the Canal Street ferry.
                </p>
                <p class="getting-here-address"><?php echo esc_html($venue_address); ?></p>
                <div class="getting-here-map-actions">
                    <a class="btn btn-primary" href="<?php echo esc_url($google_maps_url); ?>" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
                    <a class="btn btn-secondary" href="<?php echo esc_url($apple_maps_url); ?>" target="_blank" rel="noopener noreferrer">Open in Apple Maps</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Three facts -->
    <section class="content-section bg-light">
        <div class="container">
            <div class="getting-here-facts">
                <div class="getting-here-fact">
                    <span class="getting-here-fact-icon" aria-hidden="true">🅿️</span>
                    <h3>Paid lots nearby</h3>
                    <p>Garages and lots ring the Aquarium and Canal Street. The closest ones are expensive, and rates move with demand.</p>
                </div>
                <div class="getting-here-fact">
                    <span class="getting-here-fact-icon" aria-hidden="true">🚫</span>
                    <h3>Street parking is paid</h3>
                    <p>Street spaces in this area are metered and scarce on event days. Plan on a lot, transit, or a drop-off.</p>
                </div>
                <div class="getting-here-fact">
                    <span class="getting-here-fact-icon" aria-hidden="true">🚊</span>
                    <h3>Transit stops at Canal</h3>
                    <p>Streetcar, bus, and the Canal Street ferry all serve the foot of Canal, a short walk to the Plaza.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Equal options -->
    <section class="content-section bg-white" id="ways-to-arrive">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Choose the approach that fits your day</h2>
                <div class="section-divider"></div>
                <p class="section-subtitle">Each of these is a practical way to reach the Plaza. Pick the one that matches where you start, how you like to travel, and how much time you have.</p>
            </div>

            <div class="getting-here-options">
                <a class="getting-here-option" href="#ferry">
                    <span class="getting-here-option-icon" aria-hidden="true">⛴️</span>
                    <h3>West Bank: park and take the ferry</h3>
                    <p class="getting-here-option-who">Often a good fit from Algiers, Gretna, Harvey, Marrero, Westwego, and Belle Chasse</p>
                    <p>Drive to Algiers Point, park on that side of the river, and walk onto the Canal Street ferry. The boat lands beside the Aquarium, steps from the Plaza.</p>
                </a>

                <a class="getting-here-option" href="#streetcar">
                    <span class="getting-here-option-icon" aria-hidden="true">🚊</span>
                    <h3>Streetcar or bus</h3>
                    <p class="getting-here-option-who">Often a good fit from Mid-City, the Canal corridor, and the French Quarter riverfront</p>
                    <p>Canal lines 47 and 48, and Riverfront line 49, stop at Canal Street by the ferry terminal. From there it is a short walk to the Plaza.</p>
                </a>

                <a class="getting-here-option" href="#park-and-ride">
                    <span class="getting-here-option-icon" aria-hidden="true">🚉</span>
                    <h3>Park farther out, ride in</h3>
                    <p class="getting-here-option-who">Often a good fit if you want to skip downtown riverfront lots</p>
                    <p>Park near a streetcar terminal or along Canal Street, then ride to the river. Many people mix driving and transit this way.</p>
                </a>

                <a class="getting-here-option" href="#parking">
                    <span class="getting-here-option-icon" aria-hidden="true">🚗</span>
                    <h3>Park close by</h3>
                    <p class="getting-here-option-who">Often a good fit for mobility needs, small children, or a tight schedule</p>
                    <p>Use a nearby paid lot or garage. Drop-off is available at the Aquarium if someone in your group can be left at the entrance.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Jump links -->
    <nav class="getting-here-jump" aria-label="Getting here sections">
        <div class="container">
            <a href="#ferry">Ferry</a>
            <a href="#streetcar">Streetcar and bus</a>
            <a href="#park-and-ride">Park and ride</a>
            <a href="#parking">Parking</a>
            <a href="#dropoff">Drop-off</a>
            <a href="#farther">Farther away</a>
        </div>
    </nav>

    <!-- Ferry -->
    <section class="content-section bg-light" id="ferry">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Canal Street ferry</h2>
                <div class="section-divider"></div>
                <p>
                    The Canal Street–Algiers Point ferry carries pedestrians, bikes, and scooters across the Mississippi.
                    The Canal Street terminal sits at the foot of Canal, next to the Audubon Aquarium.
                    On the West Bank, the terminal is at Algiers Point, 100 Morgan Street.
                </p>
                <ul>
                    <li>Boats run about every 30 minutes. From Algiers Point they leave on the hour and half hour; from Canal Street they leave at :15 and :45.</li>
                    <li>The current adult fare is $2 each way, with reduced fares for youth, seniors, and riders with disabilities. Pay on board or with the RTA Le Pass app.</li>
                    <li>Friends of the Ferry notes free street parking in Algiers Point and a modest paid lot next to the terminal. Event-day demand can fill those spaces, so arriving with time to spare helps.</li>
                    <li>Check <a href="https://www.norta.com/" target="_blank" rel="noopener noreferrer">norta.com</a> the week of the festival for ferry status, since river conditions sometimes pause service.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Streetcar and bus -->
    <section class="content-section bg-white" id="streetcar">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Streetcar and bus</h2>
                <div class="section-divider"></div>
                <p>
                    Canal Street is the spine of downtown transit, and it ends at the river beside the Plaza.
                    Get off at Canal Street or Canal Street Ferry Terminal and walk to the Aquarium entrance.
                </p>
                <ul>
                    <li><strong>Canal streetcar 47 (Cemeteries)</strong> and <strong>48 (City Park)</strong> run the length of Canal Street from Mid-City to the ferry terminal.</li>
                    <li><strong>Riverfront streetcar 49</strong> runs along the river from the French Market to the Convention Center and stops at Canal Street.</li>
                    <li><strong>St. Charles</strong> and <strong>Rampart–St. Claude</strong> streetcars connect with Canal. Transfer to a Canal streetcar, or walk the last stretch to the river.</li>
                    <li>Canal Street is also a major bus corridor. RTA buses that serve downtown stop within a short walk of the Plaza.</li>
                    <li>A current RTA day pass covers bus, streetcar, and ferry. The Le Pass app is the simplest way to pay.</li>
                </ul>
                <p>
                    Schedules and fares:
                    <a href="https://www.norta.com/" target="_blank" rel="noopener noreferrer">norta.com</a>
                </p>
            </div>
        </div>
    </section>

    <!-- Park and ride -->
    <section class="content-section bg-light" id="park-and-ride">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Park farther out, then ride in</h2>
                <div class="section-divider"></div>
                <p>
                    If you are driving and would rather skip the lots closest to the river, park near a streetcar and ride the last stretch.
                    These terminals and corridors are common places to start:
                </p>
                <ul>
                    <li><strong>Cemeteries Transit Center</strong> at Canal Street and City Park Avenue, the end of the 47</li>
                    <li><strong>City Park / Museum of Art</strong>, the end of the 48</li>
                    <li><strong>French Market</strong>, the French Quarter end of Riverfront 49</li>
                    <li>Canal streetcar stops farther inland, where parking is often easier than at the riverfront</li>
                </ul>
                <p>From any of these, ride toward the river and get off at Canal Street.</p>
            </div>
        </div>
    </section>

    <!-- Parking -->
    <section class="content-section bg-white" id="parking">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Parking near the Plaza</h2>
                <div class="section-divider"></div>
                <p>
                    Paid lots and garages sit around the Aquarium, Canal Place, the Central Business District, and the riverfront.
                    Closest is usually most expensive. Rates change with demand, and event-day prices can differ from weekday posted rates.
                </p>
                <ul>
                    <li>Plan on paying for parking if you drive to the riverfront.</li>
                    <li>Lots a few blocks inland, toward the CBD, are often less expensive than the garages at Canal and the river.</li>
                    <li>Parking apps can show current rates and let you reserve a space before you leave home.</li>
                    <li>The Aquarium publishes nearby lots and visitor parking notes on its
                        <a href="https://audubonnatureinstitute.org/directions-parking-aquarium" target="_blank" rel="noopener noreferrer">Directions &amp; Parking</a> page.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Drop-off -->
    <section class="content-section bg-light" id="dropoff">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Drop-off and accessibility</h2>
                <div class="section-divider"></div>
                <p>
                    If someone in your group needs a short walk, a drop-off at the Aquarium can be simpler than parking at the riverfront.
                </p>
                <ul>
                    <li>Visitor drop-off and pick-up is permitted at the Aquarium front gate.</li>
                    <li>Audubon lists an accessible guest drop-off at 302 North Front Street.</li>
                    <li>Streetcars, buses, and the Canal Street ferry are accessible for mobility devices. Confirm current vehicle details with RTA if you need them.</li>
                    <li>Accessible parking spaces are available in nearby paid lots on a first-come basis.</li>
                </ul>
                <p>
                    More accessibility detail:
                    <a href="https://audubonnatureinstitute.org/aquarium-accessibility" target="_blank" rel="noopener noreferrer">Aquarium accessibility</a>
                </p>
            </div>
        </div>
    </section>

    <!-- Farther away -->
    <section class="content-section bg-white" id="farther">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Coming from farther away</h2>
                <div class="section-divider"></div>
                <p>
                    Guests drive in from across greater New Orleans and from 30 to 50 miles beyond.
                    Once you reach downtown, the same four approaches above still apply.
                </p>
                <ul>
                    <li><strong>From I-10 West:</strong> exit at Canal / Superdome, then follow Canal Street toward the river.</li>
                    <li><strong>From I-10 East:</strong> exit at Poydras Street, continue toward the CBD, then make your way to Canal and the river.</li>
                    <li><strong>From the West Bank or farther west:</strong> you can drive to Algiers Point and take the ferry, or cross the river and use transit or a downtown lot.</li>
                    <li><strong>From the Northshore, Baton Rouge, or the east:</strong> I-10 brings you into downtown. Parking farther out and riding the Canal streetcar is one way to avoid circling for a riverfront lot.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Practical notes -->
    <section class="content-section bg-light">
        <div class="container">
            <div class="getting-here-detail">
                <h2 class="section-title">Before you leave home</h2>
                <div class="section-divider"></div>
                <ul>
                    <li>Check <a href="https://www.norta.com/" target="_blank" rel="noopener noreferrer">norta.com</a> or the Le Pass app for streetcar, bus, and ferry status.</li>
                    <li>Give yourself extra time. Riverfront traffic and lot lines are common on festival days.</li>
                    <li>If you take the ferry, note the departure times from Canal Street for the trip home.</li>
                    <li>Parade details will be posted on the <a href="<?php echo esc_url(home_url('/parade/')); ?>">Parade</a> page as they are finalized. The festival itself is at the Plaza.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="content-section bg-purple text-white" style="padding: 50px 20px;">
        <div class="container">
            <div style="text-align: center; max-width: 640px; margin: 0 auto;">
                <h2 style="color: white; margin-bottom: 15px;">See you at the Plaza</h2>
                <p style="color: rgba(255,255,255,0.9); margin-bottom: 25px;">
                    However you arrive, the celebration is at <?php echo esc_html($event_location); ?>.
                </p>
                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo esc_url(home_url('/festival/')); ?>" class="btn btn-gold">Festival Details</a>
                    <a href="<?php echo esc_url(home_url('/parade/')); ?>" class="btn" style="background: white; color: var(--mardi-gras-purple);">Parade Details</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
?>
