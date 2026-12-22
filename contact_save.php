<?php
// Contact requests are disabled in the educational release, including direct POSTs.
http_response_code(403);
exit('Учебный макет: сообщения не отправляются. Не вводите реальные данные.');
