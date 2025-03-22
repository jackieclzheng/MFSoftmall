-- 1. 插入模块记录
INSERT INTO ps_module (name, active, version) 
VALUES ('emailtest', 1, '1.0.0');

-- 2. 获取模块ID
SET @module_id = LAST_INSERT_ID();

-- 3. 注册钩子
INSERT INTO ps_hook_module (id_module, id_hook, position)
SELECT @module_id, id_hook, (
    SELECT IFNULL(MAX(position), 0) + 1 
    FROM ps_hook_module 
    WHERE id_hook = h.id_hook
)
FROM ps_hook h
WHERE h.name IN ('displayHeader', 'displayHome');

-- 4. 添加模块权限
INSERT INTO ps_module_access (id_profile, id_module, view, configure, uninstall) 
VALUES (1, @module_id, 1, 1, 1);