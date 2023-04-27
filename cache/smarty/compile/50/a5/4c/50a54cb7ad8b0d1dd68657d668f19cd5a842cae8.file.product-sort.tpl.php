<?php /* Smarty version Smarty-3.1.19, created on 2017-07-18 22:28:10
         compiled from "C:\e\phpStudy\WWW\com\www.minteche.com\themes\jms_auto\product-sort.tpl" */ ?>
<?php /*%%SmartyHeaderCode:31701596ec3bae22028-19004141%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '50a54cb7ad8b0d1dd68657d668f19cd5a842cae8' => 
    array (
      0 => 'C:\\e\\phpStudy\\WWW\\com\\www.minteche.com\\themes\\jms_auto\\product-sort.tpl',
      1 => 1439983198,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '31701596ec3bae22028-19004141',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'orderby' => 0,
    'orderway' => 0,
    'request' => 0,
    'category' => 0,
    'link' => 0,
    'manufacturer' => 0,
    'supplier' => 0,
    'orderbydefault' => 0,
    'orderwaydefault' => 0,
    'PS_CATALOG_MODE' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.19',
  'unifunc' => 'content_596ec3baf15cc6_54795166',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_596ec3baf15cc6_54795166')) {function content_596ec3baf15cc6_54795166($_smarty_tpl) {?>

<?php if (isset($_smarty_tpl->tpl_vars['orderby']->value)&&isset($_smarty_tpl->tpl_vars['orderway']->value)) {?>


<?php if (!isset($_smarty_tpl->tpl_vars['request']->value)) {?>
	<!-- Sort products -->
	<?php if (isset($_GET['id_category'])&&$_GET['id_category']) {?>
		<?php $_smarty_tpl->tpl_vars['request'] = new Smarty_variable($_smarty_tpl->tpl_vars['link']->value->getPaginationLink('category',$_smarty_tpl->tpl_vars['category']->value,false,true), null, 0);?>
	<?php } elseif (isset($_GET['id_manufacturer'])&&$_GET['id_manufacturer']) {?>
		<?php $_smarty_tpl->tpl_vars['request'] = new Smarty_variable($_smarty_tpl->tpl_vars['link']->value->getPaginationLink('manufacturer',$_smarty_tpl->tpl_vars['manufacturer']->value,false,true), null, 0);?>
	<?php } elseif (isset($_GET['id_supplier'])&&$_GET['id_supplier']) {?>
		<?php $_smarty_tpl->tpl_vars['request'] = new Smarty_variable($_smarty_tpl->tpl_vars['link']->value->getPaginationLink('supplier',$_smarty_tpl->tpl_vars['supplier']->value,false,true), null, 0);?>
	<?php } else { ?>
		<?php $_smarty_tpl->tpl_vars['request'] = new Smarty_variable($_smarty_tpl->tpl_vars['link']->value->getPaginationLink(false,false,false,true), null, 0);?>
	<?php }?>
<?php }?>

<script type="text/javascript">
//<![CDATA[
$(document).ready(function()
{
	$('.dropdown-menu li > a').click(function(e){
		var requestSortProducts = '<?php echo $_smarty_tpl->tpl_vars['request']->value;?>
';		
		var splitData = $(this).data('value').split(':');
		document.location.href = requestSortProducts + ((requestSortProducts.indexOf('?') < 0) ? '?' : '&') + 'orderby=' + splitData[0] + '&orderway=' + splitData[1];
	});
	/*$('.selectProductSort').change(function()
	{
		var requestSortProducts = '<?php echo $_smarty_tpl->tpl_vars['request']->value;?>
';
		var splitData = $(this).val().split(':');
		document.location.href = requestSortProducts + ((requestSortProducts.indexOf('?') < 0) ? '?' : '&') + 'orderby=' + splitData[0] + '&orderway=' + splitData[1];
	});*/
});
//]]>
</script>

<form id="productsSortForm" action="<?php echo mb_convert_encoding(htmlspecialchars($_smarty_tpl->tpl_vars['request']->value, ENT_QUOTES, 'UTF-8', true), "HTML-ENTITIES", 'UTF-8');?>
">
		<label><?php echo smartyTranslate(array('s'=>'Sort by'),$_smarty_tpl);?>
</label>&nbsp;	
		<div class="btn-group btn-select sort-select sort-isotope">
			<a href="#" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
				<span class="value">
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value==$_smarty_tpl->tpl_vars['orderbydefault']->value) {?><?php echo smartyTranslate(array('s'=>'Sort by'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='price'&&$_smarty_tpl->tpl_vars['orderway']->value=='asc') {?><?php echo smartyTranslate(array('s'=>'Price: Lowest first'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='price'&&$_smarty_tpl->tpl_vars['orderway']->value=='desc') {?><?php echo smartyTranslate(array('s'=>'Price: Highest first'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='name'&&$_smarty_tpl->tpl_vars['orderway']->value=='asc') {?><?php echo smartyTranslate(array('s'=>'Product Name: A to Z'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='name'&&$_smarty_tpl->tpl_vars['orderway']->value=='desc') {?><?php echo smartyTranslate(array('s'=>'Product Name: Z to A'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='quantity'&&$_smarty_tpl->tpl_vars['orderway']->value=='desc') {?><?php echo smartyTranslate(array('s'=>'In stock'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='reference'&&$_smarty_tpl->tpl_vars['orderway']->value=='asc') {?><?php echo smartyTranslate(array('s'=>'Reference: Lowest first'),$_smarty_tpl);?>
<?php }?>
				<?php if ($_smarty_tpl->tpl_vars['orderby']->value=='reference'&&$_smarty_tpl->tpl_vars['orderway']->value=='desc') {?><?php echo smartyTranslate(array('s'=>'Reference: Highest first'),$_smarty_tpl);?>
<?php }?>				
				</span>
				<span class="caret min"></span>
			</a>
			<ul class="dropdown-menu">
			
				<li><a href="#" data-value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['orderbydefault']->value, ENT_QUOTES, 'UTF-8', true);?>
:<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['orderwaydefault']->value, ENT_QUOTES, 'UTF-8', true);?>
"><?php echo smartyTranslate(array('s'=>'Sort by'),$_smarty_tpl);?>
</a></li>
                <li><a href="#" data-value="price:asc"><?php echo smartyTranslate(array('s'=>'Price: Lowest first'),$_smarty_tpl);?>
</a></li>
                <li><a href="#" data-value="price:desc"><?php echo smartyTranslate(array('s'=>'Price: Highest first'),$_smarty_tpl);?>
</a></li>
                <li><a href="#" data-value="name:asc"><?php echo smartyTranslate(array('s'=>'Product Name: A to Z'),$_smarty_tpl);?>
</a></li>
                <li><a href="#" data-value="name:desc"><?php echo smartyTranslate(array('s'=>'Product Name: Z to A'),$_smarty_tpl);?>
</a></li>
                <?php if (!$_smarty_tpl->tpl_vars['PS_CATALOG_MODE']->value) {?>
                <li><a href="#" data-value="quantity:desc"><?php echo smartyTranslate(array('s'=>'In stock'),$_smarty_tpl);?>
</a></li>
                <?php }?>
                <li><a href="#" data-value="reference:asc"><?php echo smartyTranslate(array('s'=>'Reference: Lowest first'),$_smarty_tpl);?>
</a></li>
                <li><a href="#" data-value="reference:desc"><?php echo smartyTranslate(array('s'=>'Reference: Highest first'),$_smarty_tpl);?>
</a></li>
            </ul>	
		</div>
</form>
<!-- /Sort products -->
<?php }?>
<?php }} ?>
