<?php /*a:1:{s:83:"D:\phpstudy_pro\WWW\icepos_manage-master\application\admin\view\pos\saledetail.html";i:1761789831;}*/ ?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>收银流水</title>
		<link rel="stylesheet" href="/static/pear/component/pear/css/pear.css" />
		<style>
		.layui-input{width:150px;}
		.layui-form-label{width:auto;}
		.layui-form-item .layui-input-inline{width: 150px;}
		.inputdiv{display:flex;height: 38px;line-height: 38px;}
		.inputdiv i{position:absolute;right:10px;}
		.layui-table-cell .layui-table-link {color: #ff6a08!important;}}
		</style>
	</head>
	<body class="pear-container">

		<div class="layui-card">
			<div class="layui-card-body" style="min-height: 410px;">
				   <div title="小票预览">
				    <table border="0" width="100%">
				        <tbody>
				        <tr>
				            <td width="15%">
				                分店编码：
				            </td>
				            <td width="35%">
				                <label><?php echo htmlentities($data['baseflow']['branch_no']); ?></label>
				            </td>
				            <td width="15%">
				                分店名称：
				            </td>
				            <td width="35%">
				                <label><?php echo htmlentities($data['baseflow']['branch_name']); ?></label>
				            </td>
				        </tr>
				        <tr>
				            <td width="15%">
				                营业员：
				            </td>
				            <td>
				                <label>*</label>
				            </td>
				            <td>
				                收银员：
				            </td>
				            <td>
				                <label><?php echo htmlentities($data['baseflow']['oper_name']); ?></label>
				            </td>
				        </tr>
				        <tr>
				            <td colspan="1">
				                <label><?php echo htmlentities($data['baseflow']['flow_no']); ?></label>
				            </td>
				            <td colspan="3" align="right">
				                <label><?php echo htmlentities($data['baseflow']['oper_date']); ?></label>
				            </td>
				        </tr>
				    </tbody></table>
				    <hr>
				    <table id="tbItemList" border="0" cellpadding="0" cellspacing="0" width="100%">
				    	<tbody>
				    	<tr><td>货号</td><td align="right">单价</td><td align="right">数量</td><td align="right">小计</td></tr>
				    	<?php $totalAmt=0; if(is_array($data['saleflow']) || $data['saleflow'] instanceof \think\Collection || $data['saleflow'] instanceof \think\Paginator): $i = 0; $__LIST__ = $data['saleflow'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
					    	<tr><td><?php echo htmlentities($vo['item_no']); ?></td><td align="right"><?php echo htmlentities($vo['sale_price']); ?></td><td align="right"><?php echo htmlentities($vo['sale_qnty']); ?></td><td align="right"><?php echo htmlentities($vo['sale_money']); ?></td></tr>
					    	<tr><td colspan="4"><?php echo htmlentities($vo['item_name']); ?></td></tr>
				    	<?php $totalAmt+=$vo['sale_money']; ?>
				    	<?php endforeach; endif; else: echo "" ;endif; ?>
				    	</tbody>
				    	</table>
				    <hr>
				    <table border="0" cellpadding="0" cellspacing="0" width="100%">
				        <tbody><tr>
							<td style="width: 65px;">
								数量:
							</td>
							<td align="left" style="width: 100px;">
								<label><?php echo htmlentities($data['totalnum']); ?></label>
							</td>
							<td>
							</td>
							<td align="right">
								合计：
								<label id="lbSumAmt"><?php echo htmlentities($totalAmt); ?></label>
							</td>
						</tr>
				
				    </tbody></table>
				    <table id="tbPay" border="0" cellpadding="0" cellspacing="0" width="100%">
				    	<tbody>
				    	<?php if(is_array($data['payflow']) || $data['payflow'] instanceof \think\Collection || $data['payflow'] instanceof \think\Paginator): $i = 0; $__LIST__ = $data['payflow'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
				    	<tr><td></td><td></td><td align="right"><?php echo htmlentities($vo['pay_name']); ?></td><td align="right"><?php echo htmlentities($vo['pay_amount']); ?></td></tr>
				    	<?php endforeach; endif; else: echo "" ;endif; ?>
				    	</tbody>
				    </table>
				    <?php 
				    	if ($data['baseflow']['sale_way'] == "B")
				        {
				                      $totalAmt =-$totalAmt;
	                    }
				      if(!empty($data['baseflow']['vip_no'])){  ?>
				    <table id="tbVip" border="0" cellpadding="0" cellspacing="0" width="100%">
		    				<tr><td style='width: 80px;'>会员卡号：</td>
                                <td align='left'><?php echo htmlentities($data['baseflow']['vip_no']); ?></td>
                                <td style='width: 80px;'>本次积分：</td>
								<td align='left'><?php echo htmlentities($data['baseflow']['credit']); ?></td>
		                     </tr>
				    </table>
				    <?php  }  ?>
				</div>
				
			</div>
		</div>
		
		<script src="/static/lib/layui/layui.js"></script>
		<script src="/static/pear/component/pear/pear.js"></script>
		<script src="/static/js/admin/common.js"></script>
		<script>
			
			layui.use(['table', 'form', 'jquery','common','laydate'], function() {
				let table = layui.table;
				let form = layui.form;
				let $ = layui.jquery;
				let common = layui.common;
				let laydate = layui.laydate;

				
				window.refresh = function(param) {
					table.reload('saleflow-table');
				}
			})
		</script>
	</body>
</html>
