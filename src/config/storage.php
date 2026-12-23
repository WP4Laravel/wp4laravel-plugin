<?php

//	Update the location of the uploads. Set to the public storage of laravel.
//	WordPress does not create directories in a path with "../".

update_option('upload_path', dirname(ABSPATH).'/storage');
update_option('upload_url_path', '/storage');
