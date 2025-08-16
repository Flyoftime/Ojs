{**
 * templates/frontend/pages/contact.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @brief Display the page to view the press's contact details.
 *
 * @uses $currentContext Journal|Press The current journal or press
 * @uses $mailingAddress string Mailing address for the journal/press
 * @uses $contactName string Primary contact name
 * @uses $contactTitle string Primary contact title
 * @uses $contactAffiliation string Primary contact affiliation
 * @uses $contactPhone string Primary contact phone number
 * @uses $contactEmail string Primary contact email address
 * @uses $supportName string Support contact name
 * @uses $supportPhone string Support contact phone number
 * @uses $supportEmail string Support contact email address
 *}
{include file="frontend/components/header.tpl" pageTitle="about.contact"}

<main class="container main__content" id="immersion_content_main">
	<div style="width: 90%; margin: 0 auto; padding: 40px 0;">
    <h2 style="text-align: center; font-size: 2.5rem; color: #0c4673; font-weight: bold;">
        Contact
    </h2>
    <div style="width: 100px; height: 4px; background-color: #f39c12; margin: 15px auto 30px auto;"></div>

    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 40px;">
        <!-- Editorial Office -->
        <div style="background-color: #ffffff; border: 1px solid #ddd; border-radius: 10px; padding: 20px; flex: 1 1 100%; width:full ;">
            <p style="font-weight: bold; font-size: 1.1rem; color: #2c3e50;">Editorial Office of JUTI</p>
            <p style="font-size: 1rem; color: #2c3e50;">
                Gedung Teknik Informatika Lantai 2 Ruang IF-230,<br>
                Jalan Teknik Kimia, Kampus ITS Sukolilo, Surabaya, 60111
            </p>
            <p style="font-size: 1rem; color: #2c3e50;">
                Phone: +6231 – 5939214<br>
                Fax: +6231 – 5913804
            </p>
        </div>

        <!-- Principal Contact -->
        <div style="background-color: #ffffff; border: 1px solid #ddd; border-radius: 10px; padding: 20px; flex: 1 1 48%;">
            <p style="font-weight: bold; font-size: 1.1rem; color: #0c4673; border-bottom: 3px solid #3498DB; padding-bottom: 5px;">
                Principal Contact
            </p>
            <p style="font-size: 1rem; color: #2c3e50;">
                Imam Mustafa Kamal, Ph.D.<br>
                Department of Informatics, Institut Teknologi Sepuluh Nopember
            </p>
            <p style="font-size: 1rem; color: #f39c12;">imamkamal@its.ac.id</p>
        </div>

        <!-- Support Contact -->
        <div style="background-color: #ffffff; border: 1px solid #ddd; border-radius: 10px; padding: 20px; flex: 1 1 48%;">
            <p style="font-weight: bold; font-size: 1.1rem; color: #0c4673; border-bottom: 3px solid #3498DB; padding-bottom: 5px;">
                Support Contact
            </p>
            <p style="font-size: 1rem; color: #2c3e50;">
                Bintang Nuralamsyah
            </p>
            <p style="font-size: 1rem; color: #f39c12;">bintang@its.ac.id</p>
        </div>
    </div>
</div>


</main><!-- .main__content -->

{include file="frontend/components/footer.tpl"}
