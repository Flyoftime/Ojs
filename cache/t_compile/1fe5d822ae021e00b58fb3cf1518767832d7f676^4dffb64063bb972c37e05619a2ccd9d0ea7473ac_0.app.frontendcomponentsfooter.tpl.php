<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:57:28
  from 'app:frontendcomponentsfooter.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9f38f24932_12745237',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4dffb64063bb972c37e05619a2ccd9d0ea7473ac' => 
    array (
      0 => 'app:frontendcomponentsfooter.tpl',
      1 => 1755290687,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_689f9f38f24932_12745237 (Smarty_Internal_Template $_smarty_tpl) {
?>
<footer <footer id="immersion_content_footer" style="position: relative; bottom: 0; width: 100%; margin-top: auto;">
    <div class="immersion-footer-message" style="text-align: center; font-size: 1.2em; font-style: italic; background-color: #ffffff; color: #3c4956;">
        JUTI is emerging as a leading journal – showcase your work with us
    </div>

    <div style="background-color:#1A5276; height:10px;"></div>

    <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['load_script'][0], array( array('context'=>"frontend"),$_smarty_tpl ) );?>


    <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['call_hook'][0], array( array('name'=>"Templates::Common::Footer::PageFooter"),$_smarty_tpl ) );?>


</footer>
</body>
</html>
<?php }
}
