<?php
/*
Plugin Name: 服务器信息
Version: v1.3.1
Plugin URL: https://www.emlog.net/plugin/detail/584
Description: 查看服务器详细信息,包括硬件信息、PHP信息、emlog数据统计、其它相关配置信息。
Author: 子恒博客
Author URL: https://www.emlog.net/author/index/74
*/

!defined('EMLOG_ROOT') && exit('Access denied!');

if (!class_exists('ServerDetail', false)) {
    include __DIR__ . '/server_detail_class.php';
}

function server_detail_dashboard()
{
    $disk_usage = ServerDetail::getInstance()->getDiskUsage();
    $percent = round($disk_usage['percent'], 1);
    $usage = changeFileSize($disk_usage['usage']);
    $total_size = changeFileSize($disk_usage['total_size']);
    $color_class = $percent > 90 ? 'bg-danger' : ($percent > 70 ? 'bg-warning' : 'bg-primary');

    echo sprintf('<div class="col-lg-6 mb-4">
        <div class="card shadow mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            服务器磁盘容量 (%s / %s)
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">%s%%</div>
                            </div>
                            <div class="col">
                                <div class="progress progress-sm mr-2" style="height: 8px; border-radius: 10px; background: #eaecf4;">
                                    <div class="progress-bar %s" role="progressbar"
                                        style="width: %s%%; border-radius: 10px;" aria-valuenow="%s" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-muted">来自服务器信息插件，<a href="plugin.php?plugin=server_detail" class="text-primary">查看详细看板 &raquo;</a></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa fa-hdd-o fa-2x text-gray-300" style="color: #dddfeb !important;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>', $usage, $total_size, $percent, $color_class, $percent, $percent);
}


addAction('adm_menu_ext', function () {
    ServerDetail::getInstance()->server_detail_sidebar();
});
addAction('adm_main_content', 'server_detail_dashboard');