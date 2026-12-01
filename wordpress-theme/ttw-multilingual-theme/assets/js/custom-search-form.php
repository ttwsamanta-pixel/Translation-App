<div id="search-box">
    <form role="search" method="get" id="search-form" target="_top" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <div>
            <label class="screen-reader-text" for="s">Search for:</label>
            <input type="text" placeholder="Search news" value="<?php echo get_search_query(); ?>" name="s" id="s" required="required" />

            <!-- Hidden field for referrerAdCreative -->
            <input type="hidden" name="referrerAdCreative" id="referrerAdCreative" value="" />

            <input type="submit" id="search-button" value="Search" />
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Check if URL has RAC parameter
    const urlParams = new URLSearchParams(window.location.search);
    const racParam = urlParams.get("referrerAdCreative");

    // Set the hidden RAC field value if exists
    if (racParam) {
        document.getElementById("referrerAdCreative").value = racParam;
    } else {
        // Optional: set a default RAC value for organic visits
        document.getElementById("referrerAdCreative").value = "Search News Page Ad";
    }
});
</script>
