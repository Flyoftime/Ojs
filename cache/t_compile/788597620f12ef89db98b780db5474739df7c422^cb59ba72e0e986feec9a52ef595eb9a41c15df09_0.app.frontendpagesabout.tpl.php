<?php
/* Smarty version 4.5.5, created on 2025-08-16 03:43:07
  from 'app:frontendpagesabout.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689f9bdbbaba76_27336420',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cb59ba72e0e986feec9a52ef595eb9a41c15df09' => 
    array (
      0 => 'app:frontendpagesabout.tpl',
      1 => 1755290585,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/editLink.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_689f9bdbbaba76_27336420 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitle'=>"about.aboutContext"), 0, false);
?>

<main class="container-fluid main__content" id="immersion_content_main" style="padding: 10px; background-color:#F9FAFC;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-11">
      <header class="main__header">
        <h2 style="text-align: center; color: #1A5276; font-size: 32px; font-weight: bold;">About JUTI</h2>
        <hr style="width: 100px; height: 3px; background-color: #F39C12; border: none; margin: 10px auto 30px auto;" />
        <?php $_smarty_tpl->_subTemplateRender("app:frontend/components/editLink.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('page'=>"management",'op'=>"settings",'path'=>"context",'anchor'=>"masthead",'sectionTitleKey'=>"about.aboutContext"), 0, false);
?>
      </header>

      <section style="font-family: 'Segoe UI', sans-serif; width: 100%; margin: auto; padding: 40px 20px; background-color: #f9fafb;">
        
        <!-- Focus and Scope -->
        <div class="box-section" style="margin: 0 20px 30px 20px; background-color: #fff; padding: 5px 20px 20px 20px; border-radius: 12px;">
          <h4 style="color: #1a5276; margin-bottom: 10px; font-size: 24px; font-weight: bold;">Focus and Scope</h4>
          <hr style="height: 2px; background-color: #3498db; border: none; margin-bottom: 20px;" />
          <p style="color: #0a1931; font-size: 20px;"><strong>JUTI</strong> publishes original research, communications, and invited reviews in information technology and related fields. We welcome high-quality papers in:</p>
          <ul style="margin-top: 10px; color: #0a1931; font-size: 20px;">
            <li>Information Technology</li>
            <li>Computer Science</li>
            <li>Information Systems</li>
            <li>Computer Networks</li>
            <li>Software Engineering</li>
            <li>Computer Vision</li>
          </ul>
        </div>

        <!-- Publication Fees -->
        <div class="box-section" style="...">
          <h4>Publication Fees</h4>
          <hr />
          <p style="...">JUTI is fully <strong>open access and free of charge.</strong> No fees for submission or publication — we believe in sharing knowledge without barriers.</p>
        </div>

        <!-- Peer Review Process -->
        <div class="box-section" style="...">
          <h4>Peer Review Process</h4>
          <hr />
          <p style="...">All submissions go through a <strong>rigorous peer-review</strong> process:</p>
          <ul style="...">
            <li>Initial check by Editor-in-Chief (within 2 weeks).</li>
            <li>Review by at least two anonymous experts.</li>
            <li>Decision: Accept, Revise, or Reject.</li>
            <li>Final editing and layout within ~4 weeks after acceptance.</li>
          </ul>
        </div>

        <!-- Publication Frequency -->
        <div class="box-section" style="...">
          <h4>Publication Frequency</h4>
          <hr />
          <p style="...">Published <strong>twice a year</strong> (January &amp; July), each issue includes ~8 articles. Managed by the Department of Informatics, ITS.</p>
        </div>

        <!-- Open Access Policy -->
        <div class="box-section" style="...">
          <h4>Open Access Policy</h4>
          <hr />
          <p style="...">JUTI is committed to <strong>immediate open access</strong>. Authors retain full copyright under the <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0 License</a>.</p>
        </div>

        <!-- Plagiarism Policy -->
        <div class="box-section" style="...">
          <h4>Plagiarism Policy</h4>
          <hr />
          <p style="...">We uphold strict <strong>anti-plagiarism standards</strong>. All submissions are checked using reliable tools. Maximum similarity allowed: <strong>20%</strong></p>
        </div>

        <!-- Reference Management -->
        <div class="box-section" style="...">
          <h4>Reference Management</h4>
          <hr />
          <p style="...">Use <strong>IEEE citation style</strong>. Authors are encouraged to use the <strong>“Citation and Bibliography”</strong> feature in Microsoft Word.</p>
        </div>

        <!-- Stats Carousel -->
        <div id="statCarousel" style="overflow: hidden; width: 100%; position: relative; height: 300px;">
          <div id="carouselWrapper" style="display: flex; transition: transform 0.6s ease; width:300px;">
            <div style="flex: 0 0 100%; background-color: #1862dd; color: white; text-align: center; padding: 40px 20px; font-size: 64px; font-weight: bold; border-radius: 12px; margin: 10px;">
              10+<br />
              <small style="font-size: 16px; display: block; margin-top: 10px;">Tahun Publikasi</small>
            </div>
            <div style="flex: 0 0 100%; background-color: #f39c12; color: white; text-align: center; padding: 40px 20px; font-size: 64px; font-weight: bold; border-radius: 12px; margin: 10px;">
              200++<br />
              <small style="font-size: 16px; display: block; margin-top: 10px;">Artikel Terpublikasi</small>
            </div>
            <div style="flex: 0 0 100%; background-color: #34495e; color: white; text-align: center; padding: 40px 20px; font-size: 64px; font-weight: bold; border-radius: 12px; margin: 10px;">
              500+<br />
              <small style="font-size: 16px; display: block; margin-top: 10px;">Sitasi</small>
            </div>
            <div style="flex: 0 0 100%; background-color: #27ae60; color: white; text-align: center; padding: 40px 20px; font-size: 64px; font-weight: bold; border-radius: 12px; margin: 10px;">
              4<br />
              <small style="font-size: 16px; display: block; margin-top: 10px;">Terbitan per Tahun</small>
            </div>
          </div>
        </div>
        
      </section>
    </div>
  </div>
</main>

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>


<?php echo '<script'; ?>
>
  const wrapper = document.getElementById("carouselWrapper");
  let index = 0;
  const total = wrapper.children.length;

  setInterval(() => {
    index = (index + 1) % total;
    wrapper.style.transform = `translateX(-${index * 100}%)`;
  }, 3000);
<?php echo '</script'; ?>
>

<?php }
}
