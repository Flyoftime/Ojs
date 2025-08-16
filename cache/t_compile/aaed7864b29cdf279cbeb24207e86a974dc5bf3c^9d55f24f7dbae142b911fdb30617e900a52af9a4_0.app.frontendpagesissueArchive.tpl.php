<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:43:26
  from 'app:frontendpagesissueArchive.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9bee969d24_14617228',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9d55f24f7dbae142b911fdb30617e900a52af9a4' => 
    array (
      0 => 'app:frontendpagesissueArchive.tpl',
      1 => 1755290605,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_689f9bee969d24_14617228 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitleTranslated'=>$_smarty_tpl->tpl_vars['pageTitle']->value), 0, false);
?>

<main style="font-family: 'Segoe UI', sans-serif; background-color: #f9fafb; padding: 40px 20px;">
  <div style="width: 100%;  margin: 0 auto;">
    <h2 style="text-align: center; color: #1A5276 ; font-size: 48px; font-weight: bold; margin: 0 0 0 0;" >Archives</h2>
	<hr style="width: 120px; height: 3px; background-color: #F39C12; border: none; margin: 10px auto 30px auto;" />
    <p style="text-align: center; color: #6b7280; font-size: 14px;">Browse all published issues and articles</p>

    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px; margin-top: 40px; ">

   <div style="background: #ffffff; border-radius: 16px; padding: 18px; border: 1px solid #e2e8f0;">
		<div style="display: flex; flex-direction: column; gap: 30px;">
			
			<div style="position: relative; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px 20px 20px 24px; display: flex; flex-direction: column; border-left: 6px solid #0f3e63;">
			<h3 style="font-size: 16px; font-weight: 700; color:rgb(0, 0, 0); margin: 0;">Volume 11, Issue 2</h3>
			<p style="font-size: 14px; color: #4A5568; font-weight:600; margin: 4px 0;">July 2025</p>
			<p style="font-size: 13px; color: #4A5568; margin: 0 0 10px;">8 articles</p>
			<a href="#" style="font-size: 13px; font-weight: 500; color: #0f3e63; text-decoration: none;">View Issue</a>
			<span style="position: absolute; top: 20px; right: 20px; background: #22C55E; color: white; font-size: 12px; padding: 2px 12px; border-radius: 999px; font-weight: 600;">Current</span>
			</div>

			<div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px 20px 20px 24px; display: flex; flex-direction: column; border-left: 6px solid #0f3e63;">
			<h3 style="font-size: 16px; font-weight: 700; color: #000000; margin: 0;">Volume 11, Issue 1</h3>
			<p style="font-size: 14px; color: #4A5568; font-weight:600; margin: 4px 0;">January 2025</p>
			<p style="font-size: 13px; color: #4A5568; margin: 0 0 10px;">7 articles</p>
			<a href="#" style="font-size: 13px; font-weight: 500; color: #0f3e63; text-decoration: none;">View Issue</a>
			</div>

			<div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px 20px 20px 24px; display: flex; flex-direction: column; border-left: 6px solid #0f3e63;">
			<h3 style="font-size: 16px; font-weight: 700; color: #000000; margin: 0;">Volume 10, Issue 2</h3>
			<p style="font-size: 14px; font-weight:600; color: #4A5568; margin: 4px 0;">July 2024</p>
			<p style="font-size: 13px; color: #4A5568; margin: 0 0 10px;">9 articles</p>
			<a href="#" style="font-size: 13px; font-weight: 500; color: #0f3e63; text-decoration: none;">View Issue</a>
			</div>

			<div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px 20px 20px 24px; display: flex; flex-direction: column; border-left: 6px solid #0f3e63;">
			<h3 style="font-size: 16px; font-weight: 700; color: #000000; margin: 0;">Volume 10, Issue 1</h3>
			<p style="font-size: 14px; color: #4A5568; font-weight:600; margin: 4px 0;">February 2024</p>
			<p style="font-size: 13px; color: #4A5568; margin: 0 0 10px;">6 articles</p>
			<a href="#" style="font-size: 13px; font-weight: 500; color: #0f3e63; text-decoration: none;">View Issue</a>
			</div>

		</div>
	</div>


      <div style="padding: 20px; background: #FFFFFF; border-radius: 12px;">
        <h2 style="font-size: 28px; font-weight: 700; color: #1A5276; margin-bottom: 16px; margin: 0px 0 4px 0;">Recent Articles</h2>

        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, array(1,2,3), 'idx');
$_smarty_tpl->tpl_vars['idx']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['idx']->value) {
$_smarty_tpl->tpl_vars['idx']->do_else = false;
?>
        <div style="display: flex; gap: 16px; background: #fff; border: 1px solid padding: 16px; margin-bottom: 16px; ">
          <img src="/public/site/book.png" alt="cover" style="width: 100px; height: auto; border-radius: 6px;" />
          <div style="flex-grow: 1;">
            <h3 style="font-size: 20px; font-weight: 700; color: #0A1931; margin: 0 0 8px;">
              Blockchain-Based Identity Management System for IoT Devices
            </h3>
            <p style="font-size: 14px; font-weight: 500; color: #4A5568; margin: 0 0 12px;">
              This issue has been available online since February 25th, 2025, as the regular January 2025 edition. All articles are research articles written by 18 authors from two institutions: Institut Teknologi Sepuluh Nopember and Universitas Dian Nuswantoro, representing Indonesia.
            </p>
            <div style="font-size: 12px; color: #4A5568; display: flex; justify-content: space-between; align-items: center; font-weigh:500;">
              <div>
                Vol 11, No 2 (2025) &nbsp;&nbsp; <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M9 9.5C9.97222 9.5 10.7986 9.15972 11.4792 8.47917C12.1597 7.79861 12.5 6.97222 12.5 6C12.5 5.02778 12.1597 4.20139 11.4792 3.52083C10.7986 2.84028 9.97222 2.5 9 2.5C8.02778 2.5 7.20139 2.84028 6.52083 3.52083C5.84028 4.20139 5.5 5.02778 5.5 6C5.5 6.97222 5.84028 7.79861 6.52083 8.47917C7.20139 9.15972 8.02778 9.5 9 9.5ZM9 8C8.44444 8 7.97222 7.80556 7.58333 7.41667C7.19444 7.02778 7 6.55556 7 6C7 5.44444 7.19444 4.97222 7.58333 4.58333C7.97222 4.19444 8.44444 4 9 4C9.55556 4 10.0278 4.19444 10.4167 4.58333C10.8056 4.97222 11 5.44444 11 6C11 6.55556 10.8056 7.02778 10.4167 7.41667C10.0278 7.80556 9.55556 8 9 8ZM9 12C7.01944 12 5.21528 11.4549 3.5875 10.3646C1.95972 9.27431 0.763889 7.81944 0 6C0.763889 4.18056 1.95972 2.72569 3.5875 1.63542C5.21528 0.545139 7.01944 0 9 0C10.9806 0 12.7847 0.545139 14.4125 1.63542C16.0403 2.72569 17.2361 4.18056 18 6C17.2361 7.81944 16.0403 9.27431 14.4125 10.3646C12.7847 11.4549 10.9806 12 9 12ZM9 10.5C10.5556 10.5 11.9931 10.0972 13.3125 9.29167C14.6319 8.48611 15.6458 7.38889 16.3542 6C15.6458 4.61111 14.6319 3.51389 13.3125 2.70833C11.9931 1.90278 10.5556 1.5 9 1.5C7.44444 1.5 6.00694 1.90278 4.6875 2.70833C3.36806 3.51389 2.35417 4.61111 1.64583 6C2.35417 7.38889 3.36806 8.48611 4.6875 9.29167C6.00694 10.0972 7.44444 10.5 9 10.5Z" fill="#4A5568"/>
				</svg>
				892 views &nbsp;&nbsp; <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M6 10L2 6L3.0625 4.9375L5.25 7.125V0H6.75V7.125L8.9375 4.9375L10 6L6 10ZM1.49417 13C1.08139 13 0.729167 12.8531 0.4375 12.5594C0.145833 12.2656 0 11.9125 0 11.5V10H1.5V11.5H10.5V10H12V11.5C12 11.9125 11.8531 12.2656 11.5592 12.5594C11.2653 12.8531 10.9119 13 10.4992 13H1.49417Z" fill="#4A5568"/>
					</svg>
				189 downloads
              </div>
              <div style="display: flex; gap: 8px;">
               <button href="#" style="
					display: inline-flex;
					align-items: center;
					gap: 6px;
					font-size: 14px;
					color: #0f172a;
					padding: 6px 14px;
					border: 1px solid #e2e8f0;
					border-radius: 8px;
					text-decoration: none;
					background-color: white;
					font-weight: 500;
					">
					<svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9 9.5C9.97222 9.5 10.7986 9.15972 11.4792 8.47917C12.1597 7.79861 12.5 6.97222 12.5 6C12.5 5.02778 12.1597 4.20139 11.4792 3.52083C10.7986 2.84028 9.97222 2.5 9 2.5C8.02778 2.5 7.20139 2.84028 6.52083 3.52083C5.84028 4.20139 5.5 5.02778 5.5 6C5.5 6.97222 5.84028 7.79861 6.52083 8.47917C7.20139 9.15972 8.02778 9.5 9 9.5ZM9 8C8.44444 8 7.97222 7.80556 7.58333 7.41667C7.19444 7.02778 7 6.55556 7 6C7 5.44444 7.19444 4.97222 7.58333 4.58333C7.97222 4.19444 8.44444 4 9 4C9.55556 4 10.0278 4.19444 10.4167 4.58333C10.8056 4.97222 11 5.44444 11 6C11 6.55556 10.8056 7.02778 10.4167 7.41667C10.0278 7.80556 9.55556 8 9 8ZM9 12C7.01944 12 5.21528 11.4549 3.5875 10.3646C1.95972 9.27431 0.763889 7.81944 0 6C0.763889 4.18056 1.95972 2.72569 3.5875 1.63542C5.21528 0.545139 7.01944 0 9 0C10.9806 0 12.7847 0.545139 14.4125 1.63542C16.0403 2.72569 17.2361 4.18056 18 6C17.2361 7.81944 16.0403 9.27431 14.4125 10.3646C12.7847 11.4549 10.9806 12 9 12ZM9 10.5C10.5556 10.5 11.9931 10.0972 13.3125 9.29167C14.6319 8.48611 15.6458 7.38889 16.3542 6C15.6458 4.61111 14.6319 3.51389 13.3125 2.70833C11.9931 1.90278 10.5556 1.5 9 1.5C7.44444 1.5 6.00694 1.90278 4.6875 2.70833C3.36806 3.51389 2.35417 4.61111 1.64583 6C2.35417 7.38889 3.36806 8.48611 4.6875 9.29167C6.00694 10.0972 7.44444 10.5 9 10.5Z" fill="#020617"/>
					</svg>
					View
					</button>

               <button href="#" style="
					display: inline-flex;
					align-items: center;
					gap: 6px;
					font-size: 14px;
					color: #0f172a;
					padding: 6px 14px;
					border: 1px solid #e2e8f0;
					border-radius: 8px;
					text-decoration: none;
					background-color: white;
					font-weight: 500;
					">
					<svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M6 10L2 6L3.0625 4.9375L5.25 7.125V0H6.75V7.125L8.9375 4.9375L10 6L6 10ZM1.49417 13C1.08139 13 0.729167 12.8531 0.4375 12.5594C0.145833 12.2656 0 11.9125 0 11.5V10H1.5V11.5H10.5V10H12V11.5C12 11.9125 11.8531 12.2656 11.5592 12.5594C11.2653 12.8531 10.9119 13 10.4992 13H1.49417Z" fill="#020617"/>
					</svg>
					PDF
					</button>
              </div>
            </div>
          </div>
        </div>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

        <div style="text-align: center; margin-top: 24px;">
          <button style="width: 100%; padding: 10px; font-size: 13px; background: white; border: 1px solid #d1d5db; border-radius: 6px; color: #0A1931; cursor: pointer;">
            Load More Articles
          </button>
        </div>
      </div>
    </div>

    <!-- Advanced Search Section -->
    <div style="margin-top: 60px; text-align: center; background: #EFF6FF; padding: 30px 20px; border-radius: 12px;">
      <h3 style="font-size: 18px; font-weight: 600; color: #1A5276; margin-bottom: 6px; margin: 0 0 0 0;">Looking for specific research?</h3>
      <p style="font-size: 14px; color: #1A5276; margin-bottom: 16px;">
        Use our advanced search to find articles by keywords, authors, or topics
      </p>
      <a href="#" style="padding: 10px 20px; font-size: 13px; background-color: #1A5276; color: #F8FAFC; border-radius: 6px; text-decoration: none; font-weight:500;">
        Advanced Search
      </a>
    </div>
  </div>
</main>

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
