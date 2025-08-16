<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:44:12
  from 'app:frontendcomponentsheader.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9c1ce0e955_11481572',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '10ae5578a0959129b8d4ceeb9f99c1bb2a9cbd65' => 
    array (
      0 => 'app:frontendcomponentsheader.tpl',
      1 => 1755290527,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/headerHead.tpl' => 1,
  ),
),false)) {
function content_689f9c1ce0e955_11481572 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\laragon\\www\\ojs-3.5.0-1\\lib\\pkp\\lib\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.replace.php','function'=>'smarty_modifier_replace',),));
?>

<?php $_smarty_tpl->_assignInScope('showingLogo', true);
if (!$_smarty_tpl->tpl_vars['displayPageHeaderLogo']->value) {
$_smarty_tpl->_assignInScope('showingLogo', false);
}
$_smarty_tpl->_assignInScope('localeShow', false);
if ($_smarty_tpl->tpl_vars['languageToggleLocales']->value && call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'count' ][ 0 ], array( $_smarty_tpl->tpl_vars['languageToggleLocales']->value )) > 1) {
$_smarty_tpl->_assignInScope('localeShow', true);
}?>

<!DOCTYPE html>
<html lang="<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['currentLocale']->value,"_","-");?>
" xml:lang="<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['currentLocale']->value,"_","-");?>
">
<?php if (!$_smarty_tpl->tpl_vars['pageTitleTranslated']->value) {
$_smarty_tpl->smarty->ext->_capture->open($_smarty_tpl, 'default', "pageTitleTranslated", null);
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>$_smarty_tpl->tpl_vars['pageTitle']->value),$_smarty_tpl ) );
$_smarty_tpl->smarty->ext->_capture->close($_smarty_tpl);
}
$_smarty_tpl->_subTemplateRender("app:frontend/components/headerHead.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<body class="page_<?php echo (($tmp = call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['requestedPage']->value )) ?? null)===null||$tmp==='' ? "index" ?? null : $tmp);?>
 op_<?php echo (($tmp = call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['requestedOp']->value )) ?? null)===null||$tmp==='' ? "index" ?? null : $tmp);
if ($_smarty_tpl->tpl_vars['showingLogo']->value) {?> has_site_logo<?php }?>" dir="<?php echo (($tmp = call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['currentLocaleLangDir']->value )) ?? null)===null||$tmp==='' ? "ltr" ?? null : $tmp);?>
">

<!-- Accessibility Skip Link -->
<div class="cmp_skip_to_content">
	<a class="visually-hidden" href="#immersion_content_main"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"navigation.skip.main"),$_smarty_tpl ) );?>
</a>
</div>

<!-- Header -->
<header class="main-header" id="immersion_content_header">
 <div class="container-header">
  <!-- Branding -->
  <div class="main-header__branding">
    <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'index'),$_smarty_tpl ) );?>
" class="branding-link">
      <h1 class="branding-title">JUTI</h1>
      <span class="branding-subtitle">Jurnal Ilmiah Teknologi Informasi</span>
    </a>
  </div>

  <!-- Search dan Account -->
  <div class="header-right">
    <!-- Search -->
    <div class="main-header__search">
      <div class="pkp_search">
        <input type="text" placeholder="Search..." />
        <button>
          <!-- Search icon SVG -->
          <svg width="43" height="43" viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M39.6042 42.0676L24.5365 26.9999C23.3906 27.993 22.0546 28.7664 20.5283 29.3202C19.0021 29.8741 17.3781 30.151 15.6562 30.151C11.5251 30.151 8.02882 28.7187 5.16729 25.8541C2.30576 22.9895 0.875 19.5329 0.875 15.4843C0.875 11.4357 2.30729 7.97909 5.17188 5.1145C8.03646 2.24992 11.5026 0.817627 15.5703 0.817627C19.638 0.817627 23.0946 2.24992 25.9401 5.1145C28.7856 7.97909 30.2083 11.4385 30.2083 15.4929C30.2083 17.1295 29.941 18.7117 29.4062 20.2395C28.8715 21.7673 28.0694 23.1996 27 24.5364L42.125 39.5468L39.6042 42.0676ZM15.599 26.7135C18.7023 26.7135 21.3402 25.6154 23.5127 23.4192C25.6848 21.223 26.7708 18.578 26.7708 15.4843C26.7708 12.3905 25.6848 9.74558 23.5127 7.5494C21.3402 5.35322 18.7023 4.25513 15.599 4.25513C12.464 4.25513 9.79913 5.35322 7.60448 7.5494C5.40983 9.74558 4.3125 12.3905 4.3125 15.4843C4.3125 18.578 5.40983 21.223 7.60448 23.4192C9.79913 25.6154 12.464 26.7135 15.599 26.7135Z" fill="white"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Account -->
    <div class="main-header__account">
      <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'user'),$_smarty_tpl ) );?>
" class="account-icon" title="Account">
        <svg width="40" height="41" viewBox="0 0 40 41" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.6885 25.35C12.9295 25.35 12.2917 25.0878 11.775 24.5635C11.2583 24.0395 11 23.3978 11 22.6385C11 21.8795 11.2622 21.2417 11.7865 20.725C12.3105 20.2083 12.9522 19.95 13.7115 19.95C14.4705 19.95 15.1083 20.2122 15.625 20.7365C16.1417 21.2605 16.4 21.9022 16.4 22.6615C16.4 23.4205 16.1378 24.0583 15.6135 24.575C15.0895 25.0917 14.4478 25.35 13.6885 25.35ZM26.3385 25.35C25.5795 25.35 24.9417 25.0878 24.425 24.5635C23.9083 24.0395 23.65 23.3978 23.65 22.6385C23.65 21.8795 23.9122 21.2417 24.4365 20.725C24.9605 20.2083 25.6022 19.95 26.3615 19.95C27.1205 19.95 27.7583 20.2122 28.275 20.7365C28.7917 21.2605 29.05 21.9022 29.05 22.6615C29.05 23.4205 28.7878 24.0583 28.2635 24.575C27.7395 25.0917 27.0978 25.35 26.3385 25.35ZM20 37.5C24.746 37.5 28.7658 35.8508 32.0595 32.5525C35.3532 29.2542 37 25.2288 37 20.4765C37 19.6255 36.9333 18.7833 36.8 17.95C36.6667 17.1167 36.5 16.35 36.3 15.65C35.6333 15.8167 34.9123 15.9333 34.137 16C33.3617 16.0667 32.5493 16.1 31.7 16.1C28.463 16.1 25.4037 15.4333 22.522 14.1C19.6407 12.7667 17.1833 10.8667 15.15 8.4C14.0167 11.1 12.3917 13.4583 10.275 15.475C8.15833 17.4917 5.73333 19.05 3 20.15V20.5C3 25.2457 4.64683 29.2655 7.9405 32.5595C11.2345 35.8532 15.2543 37.5 20 37.5ZM20 40.5C17.2333 40.5 14.6333 39.975 12.2 38.925C9.76667 37.875 7.65 36.45 5.85 34.65C4.05 32.85 2.625 30.7333 1.575 28.3C0.525 25.8667 0 23.2667 0 20.5C0 17.7333 0.525 15.1333 1.575 12.7C2.625 10.2667 4.05 8.15 5.85 6.35C7.65 4.55 9.76667 3.125 12.2 2.075C14.6333 1.025 17.2333 0.5 20 0.5C22.7667 0.5 25.3667 1.025 27.8 2.075C30.2333 3.125 32.35 4.55 34.15 6.35C35.95 8.15 37.375 10.2667 38.425 12.7C39.475 15.1333 40 17.7333 40 20.5C40 23.2667 39.475 25.8667 38.425 28.3C37.375 30.7333 35.95 32.85 34.15 34.65C32.35 36.45 30.2333 37.875 27.8 38.925C25.3667 39.975 22.7667 40.5 20 40.5ZM15.4 4.15C18.3333 7.58333 21.0417 9.93333 23.525 11.2C26.0083 12.4667 28.7333 13.1 31.7 13.1C32.5 13.1 33.1333 13.0833 33.6 13.05C34.0667 13.0167 34.5833 12.9167 35.15 12.75C33.65 10.05 31.6083 7.83333 29.025 6.1C26.4417 4.36667 23.4333 3.5 20 3.5C19.1 3.5 18.25 3.56667 17.45 3.7C16.65 3.83333 15.9667 3.98333 15.4 4.15ZM3.45 16.6C5.05 16 6.875 14.6417 8.925 12.525C10.975 10.4083 12.4333 7.85 13.3 4.85C10.4 6.15 8.20833 7.80833 6.725 9.825C5.24167 11.8417 4.15 14.1 3.45 16.6Z" fill="#1A5276"/>
</svg>

      </a>
    </div>
  </div>
</div>
</header>
<!-- Navigasi Tengah -->
<nav class="main-navigation">
	<div class="nav-wrapper">
		<ul class="pkp_navigation_primary">
			<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'index'),$_smarty_tpl ) );?>
">Home</a></li>
			<li class="dropdown">
  <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'about'),$_smarty_tpl ) );?>
">About <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12 15L7 10H17L12 15Z" fill="#1A5276"/>
</svg>
</a>
  <ul class="dropdown-menu">
    <li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'about','op'=>'publicationEthics'),$_smarty_tpl ) );?>
">Publication Ethics</a></li>
    <li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'about','op'=>'journalPolicies'),$_smarty_tpl ) );?>
">Journal Policies</a></li>
    <li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'about','op'=>'privacyStatement'),$_smarty_tpl ) );?>
">Privacy Statement</a></li>
    <li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'about','op'=>'contact'),$_smarty_tpl ) );?>
">Contact</a></li>
  </ul>
</li>

			<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'about/submissions'),$_smarty_tpl ) );?>
">Submission Guidelines</a></li>
			<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'issue/archive'),$_smarty_tpl ) );?>
">Archives</a></li>
			<li class="dropdown">
      <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'editorialTeam'),$_smarty_tpl ) );?>
"> <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'editorialTeam'),$_smarty_tpl ) );?>
">Editorial Team <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M12 15L7 10H17L12 15Z" fill="#1A5276"/>
      </svg></a>
      <ul class="dropdown-menu">
      <li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'editorialTeam','op'=>'reviewers'),$_smarty_tpl ) );?>
">Reviewers</a></li>
      </ul>
      </li>
			<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>'announcement'),$_smarty_tpl ) );?>
">Announcements</a></li>
		</ul>
	</div>
</nav>
<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
}

/* Header style */
.main-header {
  background-color: #fff;
  border-bottom: 1px solid #e0e6ed;
  padding: 12px 32px;
}

body.page_index.op_index .main-header {
  padding-top: 16px;
  padding-bottom: 12px;
}

.container-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: nowrap;
}


/* Branding */
.main-header__branding {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.branding-link {
  text-decoration: none;
  display: flex;
  flex-direction: column;
  line-height: 1.1;
}

.branding-title {
  margin: 0;
  font-size: 20px;
  font-weight: bold;
  color: #1a5276;
}

.branding-subtitle {
  font-size: 12px;
  color: #555;
  margin-top: 2px;
}

/* Search */
.pkp_search {
  background-color: #eef4ff;
  border-radius: 9999px;
  padding: 4px 10px;
  display: flex;
  align-items: center;
}

.pkp_search input[type="text"] {
  border: none;
  background: transparent;
  outline: none;
  font-size: 13px;
  width: 140px;
  color: #1a2e45;
}

.pkp_search button {
  background-color: #1a5276;
  color: white;
  border: none;
  border-radius: 50%;
  width: 26px;
  height: 26px;
  font-size: 13px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

/* Grup kanan header */
.header-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

/* Akun */
.main-header__account {
  display: flex;
  align-items: center;
}

.account-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background-color: #eef4ff;
  border-radius: 9999px;
  padding: 8px;
  width: 40px;
  height: 40px;
  transition: background 0.2s;
}

.account-icon:hover {
  background-color: #dbe9ff;
}

/* Navigation */
.main-navigation {
  background-color: #fff;
  border-top: 1px solid #e0e6ed;
}

.main-navigation .nav-wrapper {
  display: flex;
  
  justify-content: start;
  margin-left: 24px;
  padding: 12px 0;
}

.pkp_navigation_primary {
  list-style: none;
  padding-left: 0;
  margin: 0;
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 2rem;
}

.pkp_navigation_primary > li > a {
  text-decoration: none;
  color:#4A5568;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 13px;
  padding: 6px 8px;
  display: inline-block;
  transition: color 0.3s;
}

.pkp_navigation_primary > li > a:hover {
  color: #113d6d;
}

/* --- FIXED DROPDOWN --- */
.pkp_navigation_primary li.dropdown {
  position: relative;
}

.pkp_navigation_primary li.dropdown .dropdown-menu {
  display: none;
  position: absolute;
  background-color: #fff;
  border: 1px solid #ddd;
  min-width: 200px;
  top: 100%;
  left: 0;
  z-index: 999;
  padding: 6px 0;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}

.pkp_navigation_primary li.dropdown:hover .dropdown-menu {
  display: block;
}

.dropdown-menu li {
  list-style: none;
}

.dropdown-menu li a {
  display: block;
  padding: 8px 16px;
  font-size: 13px;
  color: #1a2e45;
  text-decoration: none;
}

.dropdown-menu li a:hover {
  background-color: #f4f8ff;
}



</style>
<?php }
}
