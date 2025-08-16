{**
 * templates/frontend/components/footer.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @brief Common site frontend footer.
 *
 * @uses $isFullWidth bool Should this page be displayed without sidebars? This
 *       represents a page-level override, and doesn't indicate whether or not
 *       sidebars have been configured for the site.
 *}

<footer <footer id="immersion_content_footer" style="position: relative; bottom: 0; width: 100%; margin-top: auto;">
    <div class="immersion-footer-message" style="text-align: center; font-size: 1.2em; font-style: italic; background-color: #ffffff; color: #3c4956;">
        JUTI is emerging as a leading journal – showcase your work with us
    </div>

    <div style="background-color:#1A5276; height:10px;"></div>

    {load_script context="frontend"}

    {call_hook name="Templates::Common::Footer::PageFooter"}

</footer>
</body>
</html>
