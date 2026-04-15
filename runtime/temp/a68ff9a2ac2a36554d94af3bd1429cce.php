<?php /*a:4:{s:80:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\add.html";i:1761789831;s:86:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\add_basic.html";i:1761789831;s:87:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\add_access.html";i:1761789831;s:86:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\product\add_price.html";i:1761789831;}*/ ?>
<!DOCTYPE html>
<html lang="en"  xmlns:th="http://www.thymeleaf.org">
<head>
    <meta charset="UTF-8">
    <title>新增商品</title>
    <link rel="stylesheet" href="/static/pear/component/pear/css/pear.css" />
    <style>
    #tabbox{display:none;}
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
				  </ul>
				  <div class="layui-tab-content">
				    <div class="layui-tab-item layui-show">
				    	 <div class="layui-form-item">
    <label class="layui-form-label">商品货号</label>
    <div class="layui-input-inline">
      <input type="text" name="item_no" maxlength="40" required  lay-verify="required" placeholder="请输入商品货号" autocomplete="off" class="layui-input">
    </div>
    
    <label class="layui-form-label">商品名称</label>
    <div class="layui-input-inline">
      <input type="text" name="item_name" required  lay-verify="required" placeholder="请输入商品名称" autocomplete="off" class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">自编码</label>
    <div class="layui-input-inline">
      <input type="text" name="item_subno" maxlength="40" required  lay-verify="required" placeholder="请输入自编码" autocomplete="off" class="layui-input">
    </div>
    
    <label class="layui-form-label">助记码</label>
    <div class="layui-input-inline">
      <input type="text" name="item_rem" required  lay-verify="required" placeholder="请输入助记码" autocomplete="off" class="layui-input">
    </div>
  </div>
  
 <div class="layui-form-item">
    <label class="layui-form-label">品 牌</label>
    <div class="layui-input-inline">
      <select name="brand" id='brand' lay-verify="required">
             <option value="">请选择品牌</option>
             <?php if(is_array($brandarr) || $brandarr instanceof \think\Collection || $brandarr instanceof \think\Paginator): $i = 0; $__LIST__ = $brandarr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
             <option value="<?php echo htmlentities($vo['code_id']); ?>|<?php echo htmlentities($vo['code_name']); ?>"><?php echo htmlentities($vo['code_name']); ?></option>
             <?php endforeach; endif; else: echo "" ;endif; ?>
         </select>
    </div>
    
    <label class="layui-form-label">简 称</label>
    <div class="layui-input-inline">
      <input type="text" name="item_subname" placeholder="请输入简 称" autocomplete="off" class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">商品分类</label>
    <div class="layui-input-inline">
        <select name="item_clsno" id='item_clsno'>
                <option value="">请选择商品分类</option>
                <?php if(is_array($clsarr) || $clsarr instanceof \think\Collection || $clsarr instanceof \think\Paginator): $i = 0; $__LIST__ = $clsarr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <option value="<?php echo htmlentities($vo['item_clsno']); ?>" <?php if($clsno == $vo['item_clsno']): ?>selected="selected"<?php endif; ?>><?php echo htmlentities($vo['item_clsno']); ?>|<?php echo htmlentities($vo['item_clsname']); ?></option>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </select>
    </div>
    
    <label class="layui-form-label">规 格</label>
    <div class="layui-input-inline">
      <input type="text" name="item_size" placeholder="请输入规 格" autocomplete="off" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">供应商</label>
    <div class="layui-input-inline">
        <select id='mian_supcust' name='mian_supcust'>
                <option value="">请选择供应商</option>
                <?php if(is_array($suparr) || $suparr instanceof \think\Collection || $suparr instanceof \think\Paginator): $i = 0; $__LIST__ = $suparr;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <option value="<?php echo htmlentities($vo['sp_no']); ?>"><?php echo htmlentities($vo['sp_no']); ?>|<?php echo htmlentities($vo['sp_company']); ?></option>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </select>
    </div>
    
    <label class="layui-form-label">单 位</label>
    <div class="layui-input-inline">
      <input type="text" name="unit_no" placeholder="请输入商品单位" autocomplete="off" class="layui-input">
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
      <input name="purchase_spec" type="text" value="1.00" id="purchase_spec" class="layui-input"/>
    </div>
    
    <label class="layui-form-label">毛利率</label>
    <div class="layui-input-inline">
      <input type="text" value="" id="txtMlRate" class="layui-input"/>
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">商品类型</label>
    <div class="layui-input-inline">
      <select name="combine_sta" id='combine_sta'>
                <option value="0">普通商品</option>
                <option value="1">捆绑商品</option>
                <option value="2">制单拆分</option>
                <option value="3">制单组合</option>
                <option value="6">自动转货</option>
                <option value="7">自动加工</option>
       </select>
    </div>
    
    <label class="layui-form-label">计价方式</label>
    <div class="layui-input-inline">
    	<select name="num3" id='num3'>
        		<option value="0">普通</option>
                <option value="1">计重</option>
                <option value="2">计数</option>
        </select>
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">进 价</label>
    <div class="layui-input-inline">
      <input name="price" type="text" value="0.00" maxlength="40" id="price" class="layui-input" onchange="autoCacluate();" >
    </div>
    
    <label class="layui-form-label">零售价</label>
    <div class="layui-input-inline">
      <input name="sale_price" type="text" value="" id="sale_price" class="layui-input" onchange="autoCacluate();">
    </div>
  </div>
  
    
  <div class="layui-form-item">
    <label class="layui-form-label">批发价</label>
    <div class="layui-input-inline">
      <input name="base_price" type="text" value="0.00" maxlength="40" id="base_price" class="layui-input">
    </div>
    
    <label class="layui-form-label">最低售价</label>
    <div class="layui-input-inline">
      <input name="sale_min_price" type="text" value="0.00" id="sale_min_price" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">配送价</label>
    <div class="layui-input-inline">
      <input name="trans_price" type="text" value="0.00" maxlength="40" id="trans_price" class="layui-input">
    </div>
    
    <label class="layui-form-label">会员价1</label>
    <div class="layui-input-inline">
      <input name="vip_price" type="text" value="0.00" id="vip_price" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
   	<label class="layui-form-label">前台打折</label>
    <div class="layui-input-inline">
      <input id="change_price" type="checkbox" name="change_price" value='1' title="是">
    </div>
    <label class="layui-form-label">前台议价</label>
    <div class="layui-input-inline">
      <input id="is_focus" type="checkbox" name="is_focus" value='1' title="是">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">是否积分</label>
    <div class="layui-input-inline">
      <input id="vip_acc_flag" type="checkbox" name="vip_acc_flag" value='1' title="是">
    </div>
    
    <label class="layui-form-label">线上配送</label>
    <div class="layui-input-inline">
       <input id="is_open" type="checkbox" name="is_open" value='1' title="是">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">是否批发</label>
    <div class="layui-input-block">
      <input id="is_pifa" type="checkbox" name="is_pifa" value='1' title="是">
    </div>
   
  </div>
				    </div>
				    <div class="layui-tab-item">
				    	 <div class="layui-form-item">
    <label class="layui-form-label">有效期</label>
    <div class="layui-input-inline">
      <input name="num2" type="text" value="0.00" id="num2" class="layui-input">天
    </div>
    
    <label class="layui-form-label">产地</label>
    <div class="layui-input-inline">
      <input name="product_area" type="text" value='' id="product_area" class="layui-input"/>
    </div>
  </div>
  
 <div class="layui-form-item">
    <label class="layui-form-label">进项税</label>
    <div class="layui-input-inline">
      <input name="purchase_tax" type="text" value="0.00" id="purchase_tax" class="layui-input">
    </div>
    
    <label class="layui-form-label">采购周期</label>
    <div class="layui-input-inline">
      <input name="po_cycle" type="text" value="0.00" id="po_cycle" class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">商品状态</label>
    <div class="layui-input-inline">
      <select name="status" id="status">
            <option value="0">0|停购,销售</option>
            <option value="1" selected>1|正常</option>
            <option value="2">2|淘汰</option>
            <option value="3">3|采购,停售</option>
            <option value="4">4|停购,停售</option>
        </select>
    </div>
    
    <label class="layui-form-label">销项税</label>
    <div class="layui-input-inline">
      <input name="sale_tax" type="text" value="0.00" id="sale_tax" class="layui-input" >
    </div>
  </div>
  
 <div class="layui-form-item">
    <label class="layui-form-label">积分值</label>
    <div class="layui-input-inline">
      <input name="vip_acc_num" type="text" value="0.00" id="vip_acc_num" class="layui-input">
    </div>
    
    <label class="layui-form-label">商品备注</label>
    <div class="layui-input-inline">
      <input name="other1" type="text" maxlength="200" id="other1"  class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
    <label class="layui-form-label">创建人</label>
    <div class="layui-input-inline">
       <input name="txtBuildMan" type="text" value="管理员" id="txtBuildMan" disabled="disabled" class="layui-input">
    </div>
    
    <label class="layui-form-label">创建日期</label>
    <div class="layui-input-inline">
      <input name="build_date" type="text" value="" id="build_date" disabled="disabled" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
    <label class="layui-form-label">修改人</label>
    <div class="layui-input-inline">
       <input name="txtModiOper" type="text" value="管理员" id="txtModiOper" disabled="disabled" class="layui-input">
    </div>
    
    <label class="layui-form-label">修改日期</label>
    <div class="layui-input-inline">
      <input name="modify_date" type="text" value="" id="modify_date" disabled="disabled" class="layui-input">
    </div>
  </div>
				    </div>
				    <div class="layui-tab-item">
				    	 <div class="layui-form-item">
    <label class="layui-form-label">会员价2</label>
    <div class="layui-input-inline">
      <input name="vip_price2" type="text" value="0.00" id="vip_price2"  class="layui-input">
    </div>
     <label class="layui-form-label">配送费</label>
    <div class="layui-input-inline">
      <input name="shipment_spec" type="text" value="0.00" id="shipment_spec"  class="layui-input">
    </div>
  </div>
  
   <div class="layui-form-item">
     <label class="layui-form-label">批发价1</label>
    <div class="layui-input-inline">
       <input name="base_price1" type="text" value="0.00" id="base_price1" class="layui-input">
    </div>
    
    <label class="layui-form-label">批发价2</label>
    <div class="layui-input-inline">
      <input name="base_price2" type="text" value="0.00" id="base_price2" class="layui-input">
    </div>
  </div>
  
  <div class="layui-form-item">
     <label class="layui-form-label">批发价3</label>
    <div class="layui-input-inline">
        <input name="base_price3" type="text" value="0.00" id="base_price3" class="layui-input">
    </div>
    
    <label class="layui-form-label">批发价4</label>
    <div class="layui-input-inline">
      <input name="base_price4" type="text" value="0.00" id="base_price4" class="layui-input">
    </div>
  </div>
				    </div>
				  </div>
				</div>
			
                 <p style="color:#ff6a08;text-align:center;"> * 添加商品信息后可以再点击"编辑"上传图片、添加供应商价格等信息</p>
                 
        		<input name="id" type="hidden" value="<?php echo htmlentities($one['id']); ?>"/>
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
<script src="/static/lib/layui/layui.js"></script>
<script src="/static/pear/component/pear/pear.js"></script>
<script>
layui.use(['form','jquery'],function(){
    let form = layui.form;
    let $ = layui.jquery;
    var path="/<?php echo htmlentities($MODULE_NAME); ?>/Product";
	var _url="/addPost";
	//加载完成显示所有标签页
	$("#tabbox").show();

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