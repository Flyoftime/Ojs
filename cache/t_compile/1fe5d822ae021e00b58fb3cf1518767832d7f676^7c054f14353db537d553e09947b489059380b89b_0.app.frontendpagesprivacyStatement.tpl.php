<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:57:28
  from 'app:frontendpagesprivacyStatement.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9f389eb0c3_06246025',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7c054f14353db537d553e09947b489059380b89b' => 
    array (
      0 => 'app:frontendpagesprivacyStatement.tpl',
      1 => 1751727950,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_689f9f389eb0c3_06246025 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<main class="page" role="main" style="min-height: 80vh; display: flex; flex-direction: column; justify-content: space-between;">

<section style="font-family: 'Segoe UI', sans-serif; width: 100%; margin: auto; padding: 40px 20px; background-color: #f9fafb; flex-grow: 1;">
    <h2 style="text-align: center; color: #1A5276; font-size: 28px; font-weight: bold;">Privacy Statement</h2>
    <hr style="width: 380px; height: 3px; background-color: orange; border: none; margin: 10px auto 30px auto;" />

    <div class="box-section" style="margin: 0 20px 30px 20px; background-color: #fff; padding: 5px 20px 20px 20px; border-radius: 12px;">
        <p style="color: #0a1931; font-size: 20px;">
            The names and email addresses entered in this journal site will be used exclusively for the stated purposes of this journal and will not be made available for any other purpose or to any other party.
        </p>
    </div>
</section>

</main>

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
