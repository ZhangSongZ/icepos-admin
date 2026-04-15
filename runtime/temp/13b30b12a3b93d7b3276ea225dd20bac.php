<?php /*a:1:{s:80:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\pos\posedit.html";i:1761789831;}*/ ?>
<!DOCTYPE html>
<html lang="en"  xmlns:th="http://www.thymeleaf.org">
<head>
    <meta charset="UTF-8">
    <title>添加POS机</title>
    <link rel="stylesheet" href="/static/pear/component/pear/css/pear.css" />
</head>
<body>
<form class="layui-form" action="">
    <div class="mainBox">
        <div class="main-container">
            <div class="main-container">
                
				  <div class="layui-form-item">
				    <label class="layui-form-label">POS机编号</label>
				    <div class="layui-input-inline">
				      <input type="text" name="posid" value="<?php echo htmlentities($one['posid']); ?>" <?php if($one['posid'] != ''): ?>readonly="readonly"<?php endif; ?> placeholder="" autocomplete="off" class="layui-input">
				    </div>
				  </div>
				  
				  <div class="layui-form-item">
				     <label class="layui-form-label">所属门店</label>
				    <div class="layui-input-inline">
				      <select name="branch_no" lay-search <?php if($one['posid'] != ''): ?>disabled<?php endif; ?>>
				        <option value=""></option>
				        <?php if(is_array($branchs) || $branchs instanceof \think\Collection || $branchs instanceof \think\Paginator): $i = 0; $__LIST__ = $branchs;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				        <option value="<?php echo htmlentities($vo['branch_no']); ?>" <?php if($one['branch_no'] == $vo['branch_no']): ?>selected="selected"<?php endif; ?>><?php echo htmlentities($vo['branch_name']); ?></option>
				        <?php endforeach; endif; else: echo "" ;endif; ?>
				      </select>
				    </div>
				  </div>

				<div class="layui-form-item">
					<label class="layui-form-label">POS机类型</label>
					<div class="layui-input-inline">
						<select name="postype">
							<option value="0" <?php if($one['postype'] == '0'): ?>selected="selected"<?php endif; ?>>人工收银</option>
							<option value="1" <?php if($one['postype'] == '1'): ?>selected="selected"<?php endif; ?>>自助收银</option>
						</select>
					</div>
				</div>
				  
				  <div class="layui-form-item">
				    <label class="layui-form-label">POS描述</label>
				    <div class="layui-input-inline">
				      <input type="text" name="posdesc" value="<?php echo htmlentities($one['posdesc']); ?>" placeholder="" autocomplete="off" class="layui-input">
				    </div>
				  </div>
				  
				  <?php if(isset($isadd)): ?>
        			<input name="act" type="hidden" value="add"/>
        			<?php else: ?>
       				<input name="act" type="hidden" value="edit"/>
        		<?php endif; ?>
            </div>
        </div>
    </div>
    <div class="bottom">
        <div class="button-container">
            <button type="submit" class="pear-btn pear-btn-primary pear-btn-sm" lay-submit="" lay-filter="pos-save">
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
    var path="<?php echo U('pos/posno','',''); ?>";
	
	var _url="/save";	
    form.on('submit(pos-save)', function(data){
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
                        parent.layui.table.reload("pos-table");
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