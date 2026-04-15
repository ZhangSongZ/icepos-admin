<?php /*a:9:{s:81:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit.html";i:1761789831;s:87:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_basic.html";i:1761789831;s:88:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_access.html";i:1761789831;s:87:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_price.html";i:1761789831;s:89:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_content.html";i:1761789831;s:94:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_branch_price.html";i:1761789831;s:89:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_barcode.html";i:1761789831;s:87:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_saler.html";i:1761789831;s:88:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\edit_images.html";i:1761789831;}*/ ?>
<!DOCTYPE html>
<html lang="en"  xmlns:th="http://www.thymeleaf.org">
<head>
    <meta charset="UTF-8">
    <title>编辑商品</title>
    <link rel="stylesheet" href="/static/pear/component/pear/css/pear.css" />
    <script type="text/javascript" charset="utf-8" src="/static/ueditor/ueditor.config.js"></script>
	<script type="text/javascript" charset="utf-8" src="/static/ueditor/ueditor.all.js"></script>
	<script type="text/javascript" charset="utf-8" src="/static/ueditor/lang/zh-cn/zh-cn.js"></script>
    <style>
    #tabbox,#bp_div{display:none;}
    </style>
</head>
<body>
<form class="layui-form" action="">
    <div class="mainBox" id="tabbox">
        <div class="main-container">
            <div class="main-container">
            
	            <div class="layui-tab">
				  <ul class="layui-tab-title">
				    <li class="layui-this">基本信息</li>
				    <li>辅助属性</li>
				    <li>其他价格</li>
				    <li>商品介绍</li>
				    <li>分店价格</li>
				    <li>附加条码</li>
				    <li>供应商价格</li>
				    <li>图片上传</li>
				  </ul>
				  <div class="layui-tab-content">
				    <div class="layui-tab-item layui-show">
				    	 <div class="layui-form-item">
    <label class="layui-form-label">商品货号</label>
    <div class="layui-input-inline">
      <input type="text" name="item_no" value="<?php echo htmlentities($one['item_no']); ?>" maxlength="40" required  lay-verify="required" placeholder="请输入商品货号" autocomplete="off" class="layui-input">
    </div>
    
    <label class="layui-form-label">商品名称</label>
    <div class="layui-input-inline">
      <input type="text" name="item_name" value="<?php echo htmlentities($one['item_name']); ?>" required  lay-verify="required" placeholder="请输入商品名称" autocomplete="off" class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">自编码</label>
    <div class="layui-input-inline">
      <input type="text" name="item_subno" value="<?php echo htmlentities($one['item_subno']); ?>" maxlength="40" required  lay-verify="required" placeholder="请输入自编码" autocomplete="off" class="layui-input">
    </div>
    
    <label class="layui-form-label">助记码</label>
    <div class="layui-input-inline">
      <input type="text" name="item_rem" value="<?php echo htmlentities($one['item_rem']); ?>" placeholder="请输入助记码" autocomplete="off" class="layui-input">
    </div>
  </div>
  
 <div class="layui-form-item">
    <label class="layui-form-label">品 牌</label>
    <div class="layui-input-inline">
      <select name="brand" id='brand' lay-verify="required">
             <option value="">请选择品牌</option>
             <?php if(is_array($brandarr) || $brandarr instanceof \think\Collection || $brandarr instanceof \think\Paginator): $i = 0; $__LIST__ = $brandarr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
             <option value="<?php echo htmlentities($vo['code_id']); ?>|<?php echo htmlentities($vo['code_name']); ?>" <?php if($one['item_brand'] == $vo['code_id']): ?>selected="selected"<?php endif; ?>><?php echo htmlentities($vo['code_name']); ?></option>
             <?php endforeach; endif; else: echo "" ;endif; ?>
         </select>
    </div>
    
    <label class="layui-form-label">简 称</label>
    <div class="layui-input-inline">
      <input type="text" name="item_subname" value="<?php echo htmlentities($one['item_subname']); ?>" placeholder="请输入简 称" autocomplete="off" class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">商品分类</label>
    <div class="layui-input-inline">
        <select name="item_clsno" id='item_clsno'>
                <option value="">请选择商品分类</option>
                <?php if(is_array($clsarr) || $clsarr instanceof \think\Collection || $clsarr instanceof \think\Paginator): $i = 0; $__LIST__ = $clsarr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <option value="<?php echo htmlentities($vo['item_clsno']); ?>" <?php if($clsno == $vo['item_clsno'] OR $one['item_clsno'] == $vo['item_clsno']): ?>selected="selected"<?php endif; ?>><?php echo htmlentities($vo['item_clsno']); ?>|<?php echo htmlentities($vo['item_clsname']); ?></option>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </select>
    </div>
    
    <label class="layui-form-label">规 格</label>
    <div class="layui-input-inline">
      <input type="text" name="item_size" value="<?php echo htmlentities($one['item_size']); ?>" placeholder="请输入规 格" autocomplete="off" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">供应商</label>
    <div class="layui-input-inline">
        <select id='mian_supcust' name='mian_supcust'>
                <option value="">请选择供应商</option>
                <?php if(is_array($suparr) || $suparr instanceof \think\Collection || $suparr instanceof \think\Paginator): $i = 0; $__LIST__ = $suparr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <option value="<?php echo htmlentities($vo['sp_no']); ?>" <?php if($vo['sp_no'] == $one['main_supcust']): ?>selected="selected"<?php endif; ?>><?php echo htmlentities($vo['sp_no']); ?>|<?php echo htmlentities($vo['sp_company']); ?></option>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </select>
    </div>
    
    <label class="layui-form-label">单 位</label>
    <div class="layui-input-inline">
      <input type="text" name="unit_no" value="<?php echo htmlentities($one['unit_no']); ?>" placeholder="请输入商品单位" autocomplete="off" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">经营方式</label>
    <div class="layui-input-inline">
      <input value="购销" disabled='disabled' class="layui-input"/>
    </div>
    
    <label class="layui-form-label">联营扣率</label>
    <div class="layui-input-inline">
      <input type="text" value="0.00" disabled='disabled' class="layui-input"/>
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">进货规格</label>
    <div class="layui-input-inline">
      <input name="purchase_spec" type="text" value="<?php echo htmlentities($one['purchase_spec']); ?>" id="purchase_spec" class="layui-input"/>
    </div>
    
    <label class="layui-form-label">毛利率</label>
    <div class="layui-input-inline">
      <input type="text" value="<?php echo htmlentities($txtMlRate); ?>" id="txtMlRate" class="layui-input"/>
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">商品类型</label>
    <div class="layui-input-inline">
      <select name="combine_sta" id='combine_sta'>
                <option value="0" <?php if($one['combine_sta'] == 0): ?> selected<?php endif; ?>>普通商品</option>
                <option value="1" <?php if($one['combine_sta'] == 1): ?> selected<?php endif; ?>>捆绑商品</option>
                <option value="2" <?php if($one['combine_sta'] == 2): ?> selected<?php endif; ?>>制单拆分</option>
                <option value="3" <?php if($one['combine_sta'] == 3): ?> selected<?php endif; ?>>制单组合</option>
                <option value="6" <?php if($one['combine_sta'] == 6): ?> selected<?php endif; ?>>自动转货</option>
                <option value="7" <?php if($one['combine_sta'] == 7): ?> selected<?php endif; ?>>自动加工</option>
       </select>
    </div>
    
    <label class="layui-form-label">计价方式</label>
    <div class="layui-input-inline">
    	<select name="num3" id='num3'>
        		<option value="0" <?php if($one['num3'] == 0): ?> selected<?php endif; ?>>普通</option>
                <option value="1" <?php if($one['num3'] == 1): ?> selected<?php endif; ?>>计重</option>
                <option value="2" <?php if($one['num3'] == 2): ?> selected<?php endif; ?>>计数</option>
        </select>
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">进 价</label>
    <div class="layui-input-inline">
      <input name="price" type="text" value="<?php echo htmlentities($one['price']); ?>" maxlength="40" id="price" class="layui-input" onchange="autoCacluate();" >
    </div>
    
    <label class="layui-form-label">零售价</label>
    <div class="layui-input-inline">
      <input name="sale_price" type="text" value="<?php echo htmlentities($one['sale_price']); ?>" id="sale_price" class="layui-input" onchange="autoCacluate();">
    </div>
  </div>
  
    
  <div class="layui-form-item">
    <label class="layui-form-label">批发价</label>
    <div class="layui-input-inline">
      <input name="base_price" type="text" value="<?php echo htmlentities($one['base_price']); ?>" maxlength="40" id="base_price" class="layui-input">
    </div>
    
    <label class="layui-form-label">最低售价</label>
    <div class="layui-input-inline">
      <input name="sale_min_price" type="text" value="<?php echo htmlentities($one['sale_min_price']); ?>" id="sale_min_price" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">配送价</label>
    <div class="layui-input-inline">
      <input name="trans_price" type="text" value="<?php echo htmlentities($one['trans_price']); ?>" maxlength="40" id="trans_price" class="layui-input">
    </div>
    
    <label class="layui-form-label">会员价1</label>
    <div class="layui-input-inline">
      <input name="vip_price" type="text" value="<?php echo htmlentities($one['vip_price']); ?>" id="vip_price" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
   	<label class="layui-form-label">前台打折</label>
    <div class="layui-input-inline">
      <input id="change_price" type="checkbox" <?php if($one['change_price'] == 1): ?>checked="checked"<?php endif; ?> name="change_price" value='1' title="是">
    </div>
    <label class="layui-form-label">前台议价</label>
    <div class="layui-input-inline">
      <input id="is_focus" type="checkbox" <?php if($one['is_focus'] == 1): ?>checked="checked"<?php endif; ?> name="is_focus" value='1' title="是">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">是否积分</label>
    <div class="layui-input-inline">
      <input id="vip_acc_flag" type="checkbox" <?php if($one['vip_acc_flag'] == 1): ?>checked="checked"<?php endif; ?> name="vip_acc_flag" value='1' title="是">
    </div>
    
    <label class="layui-form-label">线上配送</label>
    <div class="layui-input-inline">
       <input id="is_open" type="checkbox" <?php if($one['is_open'] == 1): ?>checked="checked"<?php endif; ?> name="is_open" value='1' title="是">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">是否批发</label>
    <div class="layui-input-block">
      <input id="is_pifa" type="checkbox" <?php if($one['is_pifa'] == 1): ?>checked="checked"<?php endif; ?> name="is_pifa" value='1' title="是">
    </div>
   
  </div>
				    </div>
				    <div class="layui-tab-item">
				    	 <div class="layui-form-item">
    <label class="layui-form-label">有效期</label>
    <div class="layui-input-inline">
      <input name="num2" type="text" value="<?php echo htmlentities($one['num2']); ?>" id="num2" class="layui-input">天
    </div>
    
    <label class="layui-form-label">产地</label>
    <div class="layui-input-inline">
      <input name="product_area" type="text" value='<?php echo htmlentities($one['product_area']); ?>' id="product_area" class="layui-input"/>
    </div>
  </div>
  
 <div class="layui-form-item">
    <label class="layui-form-label">进项税</label>
    <div class="layui-input-inline">
      <input name="purchase_tax" type="text" value="<?php echo htmlentities($one['purchase_tax']); ?>" id="purchase_tax" class="layui-input">
    </div>
    
    <label class="layui-form-label">采购周期</label>
    <div class="layui-input-inline">
      <input name="po_cycle" type="text" value="<?php echo htmlentities($one['po_cycle']); ?>" id="po_cycle" class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">商品状态</label>
    <div class="layui-input-inline">
      <select name="status" id="status">
      		<option value="1" <?php if($one['status'] == 1): ?>selected<?php endif; ?> >1|正常</option>
            <option value="0" <?php if($one['status'] == 0): ?>selected<?php endif; ?>>0|停购,销售</option>
            <option value="2" <?php if($one['status'] == 2): ?>selected<?php endif; ?>>2|淘汰</option>
            <option value="3" <?php if($one['status'] == 3): ?>selected<?php endif; ?>>3|采购,停售</option>
            <option value="4" <?php if($one['status'] == 4): ?>selected<?php endif; ?>>4|停购,停售</option>
        </select>
    </div>
    
    <label class="layui-form-label">销项税</label>
    <div class="layui-input-inline">
      <input name="sale_tax" type="text" value="<?php echo htmlentities($one['sale_tax']); ?>" id="sale_tax" class="layui-input" >
    </div>
  </div>
  
 <div class="layui-form-item">
    <label class="layui-form-label">积分值</label>
    <div class="layui-input-inline">
      <input name="vip_acc_num" type="text" value="<?php echo htmlentities($one['vip_acc_num']); ?>" id="vip_acc_num" class="layui-input">
    </div>
    
    <label class="layui-form-label">商品备注</label>
    <div class="layui-input-inline">
      <input name="other1" type="text" value="<?php echo htmlentities($one['other1']); ?>" maxlength="200" id="other1"  class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">创建人</label>
    <div class="layui-input-inline">
       <input name="txtBuildMan" type="text" value="管理员" id="txtBuildMan" disabled="disabled" class="layui-input">
    </div>
    
    <label class="layui-form-label">创建日期</label>
    <div class="layui-input-inline">
      <input name="build_date" type="text" value="<?php echo htmlentities($one['build_date']); ?>" id="build_date" disabled="disabled" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">修改人</label>
    <div class="layui-input-inline">
       <input name="txtModiOper" type="text" value="管理员" id="txtModiOper" disabled="disabled" class="layui-input">
    </div>
    
    <label class="layui-form-label">修改日期</label>
    <div class="layui-input-inline">
      <input name="modify_date" type="text" value="<?php echo htmlentities($one['modify_date']); ?>" id="modify_date" disabled="disabled" class="layui-input">
    </div>
  </div>
				    </div>
				    <div class="layui-tab-item">
				    	 <div class="layui-form-item">
    <label class="layui-form-label">会员价2</label>
    <div class="layui-input-inline">
      <input name="vip_price2" type="text" value="<?php echo htmlentities($one['vip_price2']); ?>" id="vip_price2"  class="layui-input">
    </div>
    
    <label class="layui-form-label">配送费</label>
    <div class="layui-input-inline">
      <input name="shipment_spec" type="text" value="<?php echo htmlentities($one['shipment_spec']); ?>" id="shipment_spec"  class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
     <label class="layui-form-label">批发价1</label>
    <div class="layui-input-inline">
       <input name="base_price1" type="text" value="<?php echo htmlentities($one['base_price1']); ?>" id="base_price1" class="layui-input">
    </div>
    
    <label class="layui-form-label">批发价2</label>
    <div class="layui-input-inline">
      <input name="base_price2" type="text" value="<?php echo htmlentities($one['base_price2']); ?>" id="base_price2" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
     <label class="layui-form-label">批发价3</label>
    <div class="layui-input-inline">
        <input name="base_price3" type="text" value="<?php echo htmlentities($one['base_price3']); ?>" id="base_price3" class="layui-input">
    </div>
    
    <label class="layui-form-label">批发价4</label>
    <div class="layui-input-inline">
      <input name="base_price4" type="text" value="<?php echo htmlentities($one['base_price4']); ?>" id="base_price4" class="layui-input">
    </div>
  </div>
				    </div>
				    <div class="layui-tab-item">
				    	 <div class="layui-form-item">
 	<div class="layui-col-md12">
   <p style="color:#ff6a08;text-align:left;"> * 建议点击编辑器右上角 "全屏" 图标，使用全屏模式编辑</p>
   </div>
 	<div class="layui-col-md12">
   <div class="layui-input-inline" style="width: 660px; height: 400px;">
   	<script id="editor" name="content"  type="text/plain" style="width: 660px; height: 400px;"></script>
   </div>
   </div>
 </div>
				    </div>
				    <div class="layui-tab-item">
				    	<div class="" id="bp_div">
<div class=" layui-form">
	<div class="layui-form-item">
	    <label class="layui-form-label">分店编号</label>
	    <div class="layui-input-inline">
	      <select name="bp_branch_no" id="bp_branch_no" lay-filter="bp_branch_no">
	        <option value=""></option>
	        <?php if(is_array($branchs) || $branchs instanceof \think\Collection || $branchs instanceof \think\Paginator): $i = 0; $__LIST__ = $branchs;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
	        <option value="<?php echo htmlentities($vo['branch_no']); ?>"><?php echo htmlentities($vo['branch_no']); ?>  | <?php echo htmlentities($vo['branch_name']); ?></option>
	        <?php endforeach; endif; else: echo "" ;endif; ?>
	      </select>
	    </div>
	 </div>
	 <div class="layui-form-item">
	    <label class="layui-form-label">供应商</label>
	    <div class="layui-input-inline">
	      <select name="bp_sp_no" id="bp_sp_no" lay-filter="bp_sp_no">
	        <option value=""></option>
	        <?php if(is_array($suparr) || $suparr instanceof \think\Collection || $suparr instanceof \think\Paginator): $i = 0; $__LIST__ = $suparr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
	        <option value="<?php echo htmlentities($vo['sp_no']); ?>"><?php echo htmlentities($vo['sp_no']); ?> | <?php echo htmlentities($vo['sp_name']); ?></option>
	        <?php endforeach; endif; else: echo "" ;endif; ?>
	      </select>
	    </div>
	 </div>
	<div class="layui-form-item">
	    <label class="layui-form-label">进货价</label>
	    <div class="layui-input-inline">
	      <input type="text" name="bp_price" id="bp_price" placeholder="请输入进货价" value="0" autocomplete="off" class="layui-input">
	    </div>
	 </div>
	 <div class="layui-form-item">
	   <label class="layui-form-label">零售价</label>
	   <div class="layui-input-inline">
	     <input type="text" name="bp_sale_price" id="bp_sale_price" placeholder="请输入批发价" value="0" autocomplete="off" class="layui-input">
	   </div>
	 </div>
	 <div class="layui-form-item">
	   <label class="layui-form-label">批发价</label>
	   <div class="layui-input-inline">
	     <input type="text" name="bp_base_price" id="bp_base_price" placeholder="请输入批发价" value="0" autocomplete="off" class="layui-input">
	   </div>
	 </div>
	 <div class="layui-form-item">
	   <label class="layui-form-label">会员价</label>
	   <div class="layui-input-inline">
	     <input type="text" name="bp_vip_price" id="bp_vip_price" placeholder="请输入会员价" value="0" autocomplete="off" class="layui-input">
	   </div>
	 </div>
</div>
</div> 

<table style="width: 100%; height: 28px;" border="0" cellpadding="0" cellspacing="0">
  <tbody>
  	<tr>
      <td align="left">
        <input type="button" class="pear-btn pear-btn-primary" name="btnAddBranchPrice" id="btnAddBranchPrice" value="添加记录"/>
      </td>
    </tr>
  </tbody>
</table>

<div class="layui-card">
	<div class="layui-card-body">
		<table id="branchprice-table" lay-filter="branchprice-table"></table>
	</div>
</div>


				    </div>
				    <div class="layui-tab-item">
				    	<table style="width: 100%; height: 28px;" border="0" cellpadding="0" cellspacing="0">
  <tbody><tr>
      <td style="width: 100px" align="right">
        <b>商品附加条码：</b>
      </td>
      <td style="width: 280px">
        <input name="txtAddBarcode" type="text" id="txtAddBarcode" class="layui-input" style="width:250px;">
      </td>
      <td align="right">
        <input type="button" class="pear-btn pear-btn-primary" name="btnAddBarcode" id="btnAddBarcode" value="添加条码"/>
      </td>
    </tr>
  </tbody>
</table>

<div class="layui-card">
	<div class="layui-card-body">
		<table id="barcode-table" lay-filter="barcode-table"></table>
	</div>
</div>





				    </div>
				    <div class="layui-tab-item">
				    	<table style="width: 100%; height: 28px;" border="0" cellpadding="0" cellspacing="0">
  <tbody><tr>
      <td style="width: 100px" align="right">
        <b>供应商编号：</b>
      </td>
      <td style="width: 120px">
        <input name="txtAddSupcustNO" type="text" id="txtAddSupcustNO" class="layui-input" onkeyup="try{value=value.replace(/[^A-Za-z0-9]/g,'');}catch(e){};" style="width:91px;">
      </td>
      <td style="width: 100px" align="right">
        <b>约定价格：</b>
      </td>
      <td style="width:120px;">
        <input name="txtAppointted_price" type="text" id="txtAppointted_price" value="0.00" class="layui-input" style="width:91px;">
      </td>
      <td align="right">
        <input type="button" class="pear-btn pear-btn-primary" id="btnAddSupcust" value="添加记录"/>
      	<input name="hidNOCode" type="hidden" id="hidNOCode">
      </td>
    </tr>
  </tbody>
</table>

<div class="layui-card">
	<div class="layui-card-body">
		<table id="saler-table" lay-filter="saler-table"></table>
	</div>
</div>


				    </div>
				     <div class="layui-tab-item">
				    	<style type="text/css">
        .uploader-list {
            margin-left: -15px;
        }
 
        .uploader-list .info {
            position: relative;
            margin-top: -25px;
            background-color: black;
            color: white;
            filter: alpha(Opacity=80);
            -moz-opacity: 0.5;
            opacity: 0.5;
            width: 100px;
            height: 25px;
            text-align: center;
            display: none;
        }
 
        .uploader-list .handle {
            position: relative;
            background-color: black;
            color: white;
            filter: alpha(Opacity=80);
            -moz-opacity: 0.5;
            opacity: 0.5;
            width: 100px;
            text-align: right;
            height: 18px;
            margin-bottom: -18px;
            display: none;
            z-index:1000;
        }
 
        .uploader-list .handle i {
            margin-right: 5px;
        }
 
        .uploader-list .handle i:hover {
            cursor: pointer;
        }
 
        .uploader-list .file-iteme {
            margin: 12px 0 0 15px;
            padding: 1px;
            float: left;
        }
        
         .uploader-list .default-icon {
            position: absolute;
            width: 100px;
            text-align: center;
            height: 30px;
            display:none;
        }
        .uploader-list .default-icon i{
            font-size: 50px;
            color: #5ff55f;
        }
    </style>
<div class="layui-upload">
    <button type="button" class="pear-btn pear-btn-primary" id="uploader">多图片上传</button>
    <blockquote class="layui-elem-quote layui-quote-nm" style="margin-top: 10px;">
        预览图：
        <div class="layui-upload-list uploader-list" style="overflow: auto;" id="uploader-list">
            <?php if(is_array($photos) || $photos instanceof \think\Collection || $photos instanceof \think\Paginator): $i = 0; $__LIST__ = $photos;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
            	<div id="" class="file-iteme" data-itemno="<?php echo htmlentities($vo['item_no']); ?>" data-photoid="<?php echo htmlentities($vo['photo_id']); ?>">
                <div class="handle"><i class="layui-icon layui-icon-delete" data-itemno="<?php echo htmlentities($vo['item_no']); ?>" data-photoid="<?php echo htmlentities($vo['photo_id']); ?>"></i></div>
                <?php 
                	$style="";
                	$tag=0;
                	if($one['img_src']==$vo['photo_url']){
                		$tag=1;
                		$style="display:block;";
                	}
                 ?>
                <div class="default-icon" style="<?php echo htmlentities($style); ?>" data="<?php echo htmlentities($tag); ?>"><i class="layui-icon layui-icon-ok" ></i></div>
                <img style="width: 100px;height: 100px;" src="<?php echo htmlentities($vo['photo_url']); ?>">
                <div class="info"><?php echo htmlentities($vo['photo_name']); ?></div>
                </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>              
        </div>
    </blockquote>
</div>
				    </div>
				  </div>
				</div>
			
                 
        		<input name="id" type="hidden" value="<?php echo htmlentities($one['item_no']); ?>"/>
            </div>
        </div>
    </div>
    <div class="bottom">
        <div class="button-container">
            <button type="submit" class="pear-btn pear-btn-primary pear-btn-sm" lay-submit="" lay-filter="item-save">
                <i class="layui-icon layui-icon-ok"></i>
                提交
            </button>
            <button type="reset" class="pear-btn pear-btn-sm">
                <i class="layui-icon layui-icon-refresh"></i>
                重置
            </button>
        </div>
    </div>
</form>

<script type="text/html" id="branchprice-bar">
		    <a class="pear-btn pear-btn-danger pear-btn-sm" lay-event="remove_branchprice">
			<i class="layui-icon layui-icon-delete"></i></a>
</script>
<script type="text/html" id="saler-bar">
		    <a class="pear-btn pear-btn-danger pear-btn-sm" lay-event="remove_saler">
			<i class="layui-icon layui-icon-delete"></i></a>
</script>
<script type="text/html" id="barcode-bar">
		    <a class="pear-btn pear-btn-danger pear-btn-sm" lay-event="remove_barcode">
			<i class="layui-icon layui-icon-delete"></i></a>
</script>
<script src="/static/lib/layui/layui.js"></script>
<script src="/static/pear/component/pear/pear.js"></script>
<script>
var ue = UE.getEditor('editor');
//编辑器加载完毕后执行操作
ue.ready(function() {
	ue.setContent('<?php echo $one["content"]; ?>',false);
});

var path="/<?php echo htmlentities($MODULE_NAME); ?>/Product";
var _url="/editPost";
//标记处理中事件
var isAjaxing=false;
//获取分店价格-门店编号，供应商编号
var bp_branch_no='';
var bp_sp_no='';

//绑定图片上传后小图片事件
function bindImgHandler($,layer){
	 //图片上传后删除按钮
    $(document).on("mouseenter mouseleave", ".file-iteme", function(event){
        if(event.type === "mouseenter"){
            //鼠标悬浮
            $(this).children(".info").fadeIn("fast");
            $(this).children(".handle").fadeIn("fast");
            $(this).children(".default-icon").show();
        }else if(event.type === "mouseleave") {
            //鼠标离开
            $(this).children(".info").hide();
            $(this).children(".handle").hide();
            var data=$(this).children(".default-icon").attr("data");
            if(data==null||data!=1){
            	$(this).children(".default-icon").hide();
            }
        }
    });
    
    //图片上传后删除按钮点击事件
    $(document).on("click", ".file-iteme .handle i.layui-icon", function(event){
    	event.stopPropagation();
    	//异步删除图片
    	var item_no=$(this).attr("data-itemno");
    	var photo_id=$(this).attr("data-photoid");
    	var that=$(this);
    	layer.load();
    	
    	$.ajax({
            url:path+"/delPhotos",
            data:{"photo_id":photo_id},
            type:'post',
            success:function(result){
            	layer.closeAll();
                if(result.code){
                	that.parent().parent().remove();
                }else{
                    layer.msg(result.msg,{icon:2,time:1000});
                }
           
            },error:function(result){
            	
            }
        })
    	
    });
    
    //图片上传后点击设置默认图片事件
    $(document).on("click", ".file-iteme", function(event){
    	//异步删除图片
    	var item_no=$(this).attr("data-itemno");
    	var photo_id=$(this).attr("data-photoid");
    	var that=$(this);
    	layer.load();
    	
    	$.ajax({
            url:path+"/setDefaultImg",
            data:{"photo_id":photo_id,"item_no":item_no},
            type:'post',
            success:function(result){
            	layer.closeAll();
                if(result.code){
                	$(".file-iteme").children(".default-icon").attr("data",0).hide();
                	that.children(".default-icon").attr("data",1).show();
                	layer.msg(result.msg);
                }else{
                    layer.msg(result.msg,{icon:2,time:1000});
                }
           
            },error:function(result){
            	
            }
        })
    });
}

//解绑事件
function unbindImgHandler($){
 	$(document).off("mouseenter mouseleave", ".file-iteme");
    
    //图片上传后删除按钮点击事件
    $(document).off("click", ".file-iteme .handle i.layui-icon");
    
    //图片上传后删除按钮点击事件
    $(document).off("click", ".file-iteme img");
}


layui.use(['table','form','jquery','upload', 'element','layer'],function(){
	
	let table = layui.table;
	let form = layui.form;
	let $ = layui.jquery;
	let upload = layui.upload
	let element = layui.element;
	let layer = layui.layer;
	
    //图片上传
    upload.render({
        elem: '#uploader'
        ,url: "/<?php echo htmlentities($MODULE_NAME); ?>/product/upload/item_no/<?php echo htmlentities($one['item_no']); ?>"
        ,multiple: true
        ,before: function(obj){
            layer.msg('图片上传中...', {
                icon: 16,
                shade: 0.01,
                time: 0
            })
        }
        ,done: function(res){
            layer.close(layer.msg());//关闭上传提示窗口
            //解绑事件
            unbindImgHandler($);
            //重新绑定事件
            bindImgHandler($,layer);
            //上传完毕
            $('#uploader-list').append(
                '<div id="" class="file-iteme" data-itemno="'+res.data.item_no+'" data-photoid="'+res.data.photo_id+'">' +
                '<div class="handle"><i class="layui-icon layui-icon-delete" data-itemno="'+res.data.item_no+'" data-photoid="'+res.data.photo_id+'"></i></div>' +
                '<div class="default-icon" data="0"><i class="layui-icon layui-icon-ok"></i></div>' +
                '<img style="width: 100px;height: 100px;" src='+ res.data.path +'>' +
                '<div class="info">' + res.data.filename + '</div>' +
                '</div>'
            );
        }
    });
    
  	//绑定事件
    bindImgHandler($,layer);
   
	//加载完成显示所有标签页
	$("#tabbox").show();
	
	let cols_branchprice = [
							[
								{
									title: '分店编码',
									field: 'branch_no',
									width:160,
									align: 'center'
								},
								{
									title: '分店名称',
									field: 'branch_name',
									align: 'center'
								},
								{
									title: '进货价',
									field: 'price',
									align: 'center'
								},
								{
									title: '零售价',
									field: 'sale_price',
									align: 'center'
								},
								{
									title: '批发价',
									field: 'base_price',
									align: 'center'
								},
								{
									title: '会员价',
									field: 'vip_price',
									align: 'center'
								},
								{
									title: '操作',
									toolbar: '#branchprice-bar',
									align: 'center',
									width: 130
								}
							]
		];
	
	let cols_saler = [
						[
							{
								title: '供应商编码',
								field: 'sp_no',
								width:160,
								align: 'center'
							},
							{
								title: '供应商名称',
								field: 'sp_name',
								align: 'center'
							},
							{
								title: '最高价格',
								field: 'top_price',
								align: 'center'
							},
							{
								title: '最低价格',
								field: 'bottom_price',
								align: 'center'
							},
							{
								title: '最近价格',
								field: 'last_price',
								align: 'center'
							},
							{
								title: '约定价格',
								field: 'appointed_price',
								align: 'center'
							},
							{
								title: '经销方式',
								field: 'sale_way',
								align: 'center'
							},
							{
								title: '操作',
								toolbar: '#saler-bar',
								align: 'center',
								width: 130
							}
						]
	];
	
	let cols_barcode = [
							[
								{
									title: '商品货号',
									field: 'item_no',
									width:160,
									align: 'center'
								},
								{
									title: '商品条形码',
									field: 'item_barcode',
									align: 'center'
								},
								{
									title: '修改日期',
									field: 'modify_date',
									align: 'center'
								},
								{
									title: '操作',
									toolbar: '#barcode-bar',
									align: 'center',
									width: 130
								}
							]
		];
	//分店价格
	table.render({
		elem: '#branchprice-table',
		url: path+'/getAllBranchPrice?item_no=<?php echo htmlentities($one['item_no']); ?>',
		height: 'full-50',
		page: false,
		cols: cols_branchprice,
		skin: 'line',
		defaultToolbar: []
	});
	
	//附加条码
	table.render({
		elem: '#barcode-table',
		url: path+'/getAllBarcode?item_no=<?php echo htmlentities($one['item_no']); ?>',
		height: 'full-50',
		page: false,
		cols: cols_barcode,
		skin: 'line',
		defaultToolbar: []
	});
	
	//供应商价格
	table.render({
		elem: '#saler-table',
		url: path+'/getAllSupcust?item_no=<?php echo htmlentities($one['item_no']); ?>',
		height: 'full-50',
		page: false,
		cols: cols_saler,
		skin: 'line',
		defaultToolbar: []
	});
	

	//分店价格-删除事件
	table.on('tool(branchprice-table)', function(obj) {
		window.remove_branchprice(obj);
		return false;
	});
	
	//附加条码-删除事件
	table.on('tool(barcode-table)', function(obj) {
		window.remove_barcode(obj);
		return false;
	});
	
	//供应商-删除事件
	table.on('tool(saler-table)', function(obj) {
		window.remove_saler(obj);
		return false;
	});
	
	//添加分店价格
	$("#btnAddBranchPrice").click(function(){
		
		layer.open({
			  type: 1,
			  title:'添加分店价格',
			  area: ['550px', '450px'],
			  content: $('#bp_div'),
			  btn: ['确认添加', '取消'],
			  yes: function (index, layero) {
				  	var branch_no=bp_branch_no;
				  	var sp_no=bp_sp_no;
				  	var item_no="<?php echo htmlentities($one['item_no']); ?>";
		            var price = $('#bp_price').val();
		            var sale_price=$('#bp_sale_price').val();
		            var base_price=$('#bp_base_price').val();
		            var vip_price=$('#bp_vip_price').val();
		            if(branch_no==''){
		            	layer.msg("请选择分店编号");
		            	return;
		            }else if(sp_no==''){
		            	layer.msg("请选择供应商");
		            	return;
		            }
		            
		            isAjaxing=true;
		    		
		    		$.ajax({
		                url:path+"/addBranchPrice",
		                data:{	"item_no":item_no,"branch_no":branch_no,
		                		"sp_no":sp_no,"price":price,"sale_price":sale_price,
		                		"base_price":base_price,"vip_price":vip_price
		                	},
		                type:'post',
		                success:function(result){
		                    if(result.code){
		                    	 layer.close(index);
		                        layer.msg(result.msg,{icon:1,time:1000},function(){
		                            table.reload("branchprice-table");
		                        });
		                    }else{
		                        layer.msg(result.msg,{icon:2,time:1000});
		                    }
		                    isAjaxing=false;
		                },error:function(result){
		                	isAjaxing=false;
		                }
		            })
		            
		     }
		});
		
	});
	
	//删除分店价格
	window.remove_branchprice=function(obj){
		layer.confirm('确定要删除该记录?', {
			icon: 3,
			title: '提示'
		}, function(index) {
			layer.close(index);
			let loading = layer.load();
			$.ajax({
				url: path+"/delBranchPrice/id/" + obj.data['id'],
				type: 'get',
				dataType: 'json',
				success: function(result) {
					layer.close(loading);
					if (result.code) {
						layer.msg(result.msg, {
							icon: 1,
							time: 1000
						}, function() {
							table.reload("branchprice-table");
						});
					} else {
						layer.msg(result.msg, {
							icon: 2,
							time: 1000
						});
					}
				}
			})
		});
	}
	
	//添加条形码
	$("#btnAddBarcode").click(function(){
		
		var item_no="<?php echo htmlentities($one['item_no']); ?>";
		var barcode=$("#txtAddBarcode").val();
		if($.trim(barcode)==''){
			layer.msg("请输入条形码");
			return false;
		}
		if(isAjaxing){
			layer.msg("请稍后...");
			return false;
		}
		
		isAjaxing=true;
		
		$.ajax({
            url:path+"/addBarcode",
            data:{"item_no":item_no,"barcode":barcode},
            type:'post',
            success:function(result){
                if(result.code){
                    layer.msg(result.msg,{icon:1,time:1000},function(){
                        table.reload("barcode-table");
                    });
                }else{
                    layer.msg(result.msg,{icon:2,time:1000});
                }
                isAjaxing=false;
            },error:function(result){
            	isAjaxing=false;
            }
        })
        return false;
	})
	
	//删除条形码
	window.remove_barcode=function(obj){
		layer.confirm('确定要删除该条码?', {
			icon: 3,
			title: '提示'
		}, function(index) {
			layer.close(index);
			let loading = layer.load();
			$.ajax({
				url: path+"/delbarcode/item_no/" + obj.data['item_no']+"/barcode/"+obj.data['item_barcode'],
				type: 'get',
				dataType: 'json',
				success: function(result) {
					layer.close(loading);
					if (result.code) {
						layer.msg(result.msg, {
							icon: 1,
							time: 1000
						}, function() {
							table.reload("barcode-table");
						});
					} else {
						layer.msg(result.msg, {
							icon: 2,
							time: 1000
						});
					}
				}
			})
		});
	}
	
	//添加经销商价格
	$("#btnAddSupcust").click(function(){
		
		var item_no="<?php echo htmlentities($one['item_no']); ?>";
		var txtAddSupcustNO=$("#txtAddSupcustNO").val();
		var txtAppointted_price=$("#txtAppointted_price").val();
		if($.trim(txtAddSupcustNO)==''){
			layer.msg("请输入供应商编号");
			return false;
		}
		
		if($.trim(txtAppointted_price)==''||parseFloat(txtAppointted_price)==0){
			layer.msg("请输入约定价格");
			return false;
		}
	
		if(isAjaxing){
			layer.msg("请稍后...");
			return false;
		}
		
		isAjaxing=true;
		
		$.ajax({
            url:path+"/addSupcust",
            data:{"item_no":item_no,"supcust_no":txtAddSupcustNO,"price":txtAppointted_price},
            type:'post',
            success:function(result){
                if(result.code){
                    layer.msg(result.msg,{icon:1,time:1000},function(){
                        table.reload("saler-table");
                    });
                }else{
                    layer.msg(result.msg,{icon:2,time:1000});
                }
                isAjaxing=false;
            },error:function(result){
            	isAjaxing=false;
            }
        })
        return false;
	})
	
	//删除经销商价格
	window.remove_saler=function(obj){
		layer.confirm('确定要删除该记录?', {
			icon: 3,
			title: '提示'
		}, function(index) {
			layer.close(index);
			let loading = layer.load();
			$.ajax({
				url: path+"/delSupcust/item_no/" + obj.data['item_no']+"/supcust_no/"+obj.data['sp_no'],
				type: 'get',
				dataType: 'json',
				success: function(result) {
					layer.close(loading);
					if (result.code) {
						layer.msg(result.msg, {
							icon: 1,
							time: 1000
						}, function() {
							table.reload("saler-table");
						});
					} else {
						layer.msg(result.msg, {
							icon: 2,
							time: 1000
						});
					}
				}
			})
		});
	}
	
	//表单事件
	form.on('select(bp_branch_no)', function(data){
		bp_branch_no=data.value;
	});
	
	form.on('select(bp_sp_no)', function(data){
		bp_sp_no=data.value;
	});

    form.on('submit(item-save)', function(data){
        $.ajax({
            url:path+_url,
            data:JSON.stringify(data.field),
            dataType:'json',
            contentType:'application/json',
            type:'post',
            success:function(result){
                if(result.code){
                    layer.msg(result.msg,{icon:1,time:1000},function(){
                        parent.layer.close(parent.layer.getFrameIndex(window.name));//关闭当前页
                        parent.layui.table.reload("items-table");
                    });
                }else{
                    layer.msg(result.msg,{icon:2,time:1000});
                }
            }
        })
        return false;
    });
})
</script>
<script>
</script>
</body>
</html>