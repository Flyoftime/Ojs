<?php
/* Smarty version 4.5.5, created on 2025-08-16 04:03:50
  from 'app:frontendpageseditorialTeam.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689fa0b6189788_66826457',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '63c3703926f6cd217d548df875d7e1620d1ef19f' => 
    array (
      0 => 'app:frontendpageseditorialTeam.tpl',
      1 => 1753768778,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_689fa0b6189788_66826457 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitle'=>"EditorialTeam"), 0, false);
?>

<main class="page" style="padding: 40px 20px; background-color: #F8FAFC;">
  <div style="width: 100%;margin: auto;">

    <h2 style="text-align: center; color: #1A5276 ; font-size: px; font-weight: bold;">Editorial Boards</h2>
	<hr style="width: 100px; height: 3px; background-color: #F39C12; border: none; margin: 10px auto 30px auto;" />
    <p style="text-align: center; color: #6b7280; font-size: 14px;">
    Meet our distinguished editorial board members
    </p>

    <!-- Grid Editorial Members -->
 <div style="display: flex; flex-wrap: wrap; gap: 70px; justify-content: start;">
  <?php $_smarty_tpl->_assignInScope('members', array(array('name'=>'Imam Mustafa Kamal','role'=>'Editor-in-Chief','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'imamkamal@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Nanik Suciati','role'=>'Editorial Board Member','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'nanik@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Dewi Yanti Lilliana','role'=>'Editorial Board Member','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'dewi@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Riyanarto Sarno','role'=>'Editorial Board Member','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'riyanarto@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Choiru Zain','role'=>'Editorial Board Member','aff'=>'La Trobe University, Australia','email'=>'choiru@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Anton Satria Prabowo','role'=>'International Editorial Board Member','aff'=>'King Abdulaziz University, Saudi Arabia','email'=>'anton@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Tohari Ahmad','role'=>'Editorial Board Member','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'tohari@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Dohee Kim','role'=>'International Editorial Board Member','aff'=>'Pusan National University, South Korea','email'=>'dohee@knu.ac.kr','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Anindhita Dewabharata','role'=>'Editorial Board Member','aff'=>'Binus University, Indonesia','email'=>'anindhita@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Dhomaz Hatta Fudholi','role'=>'Editorial Board Member','aff'=>'Universitas Islam Indonesia, Indonesia','email'=>'dhamaz@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'I Putu Agus Eka Pratama','role'=>'Editorial Board Member','aff'=>'Udayana University, Indonesia','email'=>'eka@unud.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Umi Laili Yuhana','role'=>'Editorial Board Member','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'umi@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Lanny Sitanayah','role'=>'Editorial Board Member','aff'=>'Universitas Katolik De La Salle Manado, Indonesia','email'=>'lanny@monash.edu','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Siti Hajar Othman','role'=>'International Editorial Board Member','aff'=>'Universiti Teknologi Malaysia, Malaysia','email'=>'othman@ukm.my','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Shintami Chusnul Hidayati','role'=>'Editorial Board Member','aff'=>'Institut Teknologi Sepuluh Nopember, Indonesia','email'=>'shintami@its.ac.id','publikasi'=>array('Google Scholar','Scopus','ORCiD')),array('name'=>'Padma Nyoman Crisanpati','role'=>'International Editorial Board Member','aff'=>'Rajamangala University of Technology Thanyaburi, Thailand','email'=>'padma@tokyo.ac.jp','publikasi'=>array('Google Scholar','Scopus','ORCiD'))));?>

  <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['members']->value, 'editor');
$_smarty_tpl->tpl_vars['editor']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['editor']->value) {
$_smarty_tpl->tpl_vars['editor']->do_else = false;
?>
    <div style="flex: 1 1 380px; max-width: 480px; background: white; border: 1px solid #E2E8F0; border-radius: 10px; padding: 20px;">
      <h4 style="font-size: 24px; font-weight: 700; color: #0A1931; margin: 0 0 6px;"><?php echo $_smarty_tpl->tpl_vars['editor']->value['name'];?>
</h4>

      <?php if ($_smarty_tpl->tpl_vars['editor']->value['role'] == 'International Editorial Board Member') {?>
        <?php $_smarty_tpl->_assignInScope('badgeColor', '#6B21AF');?>
        <?php $_smarty_tpl->_assignInScope('badgeBg', '#F3E8FF');?>
      <?php } else { ?>
        <?php $_smarty_tpl->_assignInScope('badgeColor', '#1A5276');?>
        <?php $_smarty_tpl->_assignInScope('badgeBg', '#EFF6FF');?>
      <?php }?>

      <!-- Role badge -->
      <span style="
        display: inline-block;
        font-size: 13px;
        font-weight: 600;
        color: <?php echo $_smarty_tpl->tpl_vars['badgeColor']->value;?>
;
        background-color: <?php echo $_smarty_tpl->tpl_vars['badgeBg']->value;?>
;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 8px;
      ">
        <?php echo $_smarty_tpl->tpl_vars['editor']->value['role'];?>

      </span>

      <p style="font-size: 13px; color: #475569; margin: 6px 0 8px;">
        <span style="margin-right: 6px;">
        <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M7.00437 8C7.41813 8 7.77083 7.85271 8.0625 7.55813C8.35417 7.26354 8.5 6.90937 8.5 6.49562C8.5 6.08187 8.35271 5.72917 8.05812 5.4375C7.76354 5.14583 7.40938 5 6.99563 5C6.58188 5 6.22917 5.14729 5.9375 5.44188C5.64583 5.73646 5.5 6.09063 5.5 6.50438C5.5 6.91813 5.64729 7.27083 5.94187 7.5625C6.23646 7.85417 6.59062 8 7.00437 8ZM7 14.0208C8.65278 12.5347 9.89931 11.1667 10.7396 9.91667C11.5799 8.66667 12 7.54861 12 6.5625C12 5.10417 11.5243 3.89583 10.5729 2.9375C9.62153 1.97917 8.43056 1.5 7 1.5C5.56944 1.5 4.37847 1.97917 3.42708 2.9375C2.47569 3.89583 2 5.10417 2 6.5625C2 7.54861 2.42014 8.66667 3.26042 9.91667C4.10069 11.1667 5.34722 12.5347 7 14.0208ZM7 16C4.81986 14.179 3.19146 12.4877 2.11479 10.926C1.03826 9.36424 0.5 7.90972 0.5 6.5625C0.5 4.70139 1.11806 3.14236 2.35417 1.88542C3.59028 0.628472 5.13542 0 6.98958 0C8.84375 0 10.3924 0.628472 11.6354 1.88542C12.8785 3.14236 13.5 4.70139 13.5 6.5625C13.5 7.90972 12.9653 9.36111 11.8958 10.9167C10.8264 12.4722 9.19444 14.1667 7 16Z" fill="#4A5568"/>
        </svg>
        </span><?php echo $_smarty_tpl->tpl_vars['editor']->value['aff'];?>

      </p>

      <p style="font-size: 13px; color: #1A5276; margin: 0 0 8px;">
        <span style="margin-right: 6px;">
        <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M9 14L3.5 11.25V6.25L0 4.5L9 0L18 4.5V11H16.5V5.25L14.5 6.25V11.25L9 14ZM9 7.3125L14.6458 4.5L9 1.6875L3.35417 4.5L9 7.3125ZM9 12.3125L13 10.3125V7L9 9L5 7V10.3125L9 12.3125Z" fill="#4A5568"/>
        </svg>
        </span>
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['editor']->value['publikasi'], 'pub', false, NULL, 'loop', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['pub']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['pub']->value) {
$_smarty_tpl->tpl_vars['pub']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_loop']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_loop']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_loop']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_loop']->value['total'];
?>
    <?php $_smarty_tpl->_assignInScope('link', '');?>
    <?php if ($_smarty_tpl->tpl_vars['pub']->value == "Google Scholar") {?>
        <?php $_smarty_tpl->_assignInScope('link', "https://scholar.google.com/");?>
    <?php } elseif ($_smarty_tpl->tpl_vars['pub']->value == "Scopus") {?>
        <?php $_smarty_tpl->_assignInScope('link', "https://www.scopus.com/");?>
    <?php } elseif ($_smarty_tpl->tpl_vars['pub']->value == "ORCiD") {?>
        <?php $_smarty_tpl->_assignInScope('link', "https://orcid.org/");?>
    <?php }?>
    <a href="<?php echo $_smarty_tpl->tpl_vars['link']->value;?>
" target="_blank" rel="noopener" style="color: #4A5568; text-decoration: underline;"><?php echo $_smarty_tpl->tpl_vars['pub']->value;?>
</a><?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_foreach_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_loop']->value['last'] : null)) {?> | <?php }
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

      </p>

      <p style="font-size: 13px; color: #1A5276; margin: 0;">
        <span style="margin-right: 6px;"><svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1.5 12C1.0875 12 0.734375 11.8531 0.440625 11.5592C0.146875 11.2653 0 10.9119 0 10.4992V1.49417C0 1.08139 0.146875 0.729167 0.440625 0.4375C0.734375 0.145833 1.0875 0 1.5 0H14.5C14.9125 0 15.2656 0.146944 15.5594 0.440833C15.8531 0.734722 16 1.08806 16 1.50083V10.5058C16 10.9186 15.8531 11.2708 15.5594 11.5625C15.2656 11.8542 14.9125 12 14.5 12H1.5ZM8 7L1.5 3.27083V10.5H14.5V3.27083L8 7ZM8 5.22917L14.5 1.5H1.5L8 5.22917ZM1.5 3.27083V1.5V10.5V3.27083Z" fill="#4A5568"/>
        </svg>
        </span>
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo $_smarty_tpl->tpl_vars['editor']->value['email'];?>
" target="_blank" style="color: #4A5568"><?php echo $_smarty_tpl->tpl_vars['editor']->value['email'];?>
</a>
        </p>
    </div>
  <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</div>



    <!-- Editorial Board Responsibilities -->
    <div style="margin-top: 60px; background:#EFF6FF; padding: 40px 20px; border-radius: 12px;">
      <h3 style="text-align: center; font-size: 22px; font-weight: 700; color: #1A5276; margin-bottom: 10px;">
        Editorial Board Responsibilities
      </h3>
      <p style="text-align: center; max-width: 700px; margin: 0 auto 30px; color: #1A5276; font-size: 14px; font-weight:400;">
        Our editorial board members play a crucial role in maintaining the high quality and integrity of our journal. Their responsibilities include peer review, research guidance, and contributing to academic development.
      </p>

      <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
        <div style="flex: 1 1 200px; background: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 0 4px rgba(0,0,0,0.05);">
          <h4 style="font-size: 20px; font-weight: bold; color: #1A5276; margin:10px 5px 10px 5px;">Quality Control</h4>
          <p style="font-size: 15px; color: #1A5276; font-weight:500;">Ensure publications meet journal’s high standards through rigorous peer review.</p>
        </div>
        <div style="flex: 1 1 200px; background: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 0 4px rgba(0,0,0,0.05);">
          <h4 style="font-size: 20px; font-weight: bold; color: #1A5276; margin:10px 5px 10px 5px;">Peer Review</h4>
          <p style="font-size: 15px; color: #1A5276; font-weight:500;">Evaluate submissions through objective peer review processes.</p>
        </div>
        <div style="flex: 1 1 200px; background: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 0 4px rgba(0,0,0,0.05);">
          <h4 style="font-size: 20px; font-weight: bold; color: #1A5276; margin:10px 5px 10px 5px;">Journal Development</h4>
          <p style="font-size: 15px; color: #1A5276; font-weight:500;">Support innovation and outreach to grow the journal's reputation and impact.</p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
