<?php
  $config['db_dsnw'] = 'mysql://roundcube_user:roundcube@db:3306/roundcube_db';
  $config['db_dsnr'] = '';
  $config['imap_host'] = 'mail.stalco.ru:143';
  $config['smtp_host'] = 'mail.stalco.ru:25';
  $config['username_domain'] = '';
  $config['temp_dir'] = '/tmp/roundcube-temp';
  $config['skin'] = 'elastic';
  $config['request_path'] = '/';
  $config['plugins'] = array_filter(array_unique(array_merge($config['plugins'], ['archive', 'zipdownload'])));
  
