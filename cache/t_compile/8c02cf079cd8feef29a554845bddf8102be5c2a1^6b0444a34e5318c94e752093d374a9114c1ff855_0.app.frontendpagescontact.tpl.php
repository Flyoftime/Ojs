<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:57:54
  from 'app:frontendpagescontact.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9f52cb6da4_94250179',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6b0444a34e5318c94e752093d374a9114c1ff855' => 
    array (
      0 => 'app:frontendpagescontact.tpl',
      1 => 1755291473,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_689f9f52cb6da4_94250179 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitle'=>"about.contact"), 0, false);
?>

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

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
