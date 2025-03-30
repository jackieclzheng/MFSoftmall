# MySQL 5.7 (MAMP Pro) 到 MySQL 8.0 迁移指南

这个目录包含了从 MAMP Pro 的 MySQL 5.7 数据库迁移到 MySQL 8.0 的脚本。

## 前提条件

1. Docker Desktop for Mac 已安装并运行
2. MySQL 8.0 已安装并可运行
3. 管理员权限 (sudo)

## 文件说明

- `mysql-migration-script.sh`: 从 MAMP Pro 导出数据库的脚本
- `mysql-import-script.sh`: 将导出的数据导入到 MySQL 8.0 的脚本
- 导出的 SQL 文件将直接存放在脚本目录中
- `logs/`: 存放迁移过程日志的目录

## 使用方法

### 步骤 1: 导出数据

1. 确保 Docker Desktop 已启动
2. 打开终端，进入脚本目录:
   ```
   cd /Users/jackiezheng/mamppro/site/db_change_script
   ```

3. 给脚本添加执行权限:
   ```
   chmod +x mysql-migration-script.sh
   ```

4. 运行导出脚本:
   ```
   sudo ./mysql-migration-script.sh
   ```

脚本会使用 Docker 启动一个 MySQL 5.7 实例，将 MAMP Pro 的数据库目录挂载到容器中，然后导出 SQL 文件到 `backup` 目录。

### 步骤 2: 导入数据

1. 给导入脚本添加执行权限:
   ```
   chmod +x mysql-import-script.sh
   ```

2. 运行导入脚本:
   ```
   ./mysql-import-script.sh
   ```

3. 按提示输入 MySQL 8.0 的 root 密码

脚本会检查 MySQL 8.0 服务是否运行，创建新数据库，然后导入之前导出的数据。

## 故障排除

### Docker 相关问题

- 确保 Docker Desktop 正在运行
- 检查 Docker 日志: `docker logs mysql57_migration`

### MySQL 权限问题

- 确保使用 `sudo` 运行导出脚本
- 检查 MAMP 数据目录权限

### 导入错误

- 查看错误日志: `cat logs/import_yyyymmdd.log`
- 检查 SQL 文件有效性: `less backup/mamppro_dump.sql`

## 恢复备份

如果迁移失败，你可以随时使用导出的 SQL 文件重新导入。SQL 文件保存在 `backup` 目录中。

## 注意事项

- 脚本会临时更改 MAMP 数据目录的权限，完成后会恢复
- 如果 MySQL 5.7 和 8.0 之间有不兼容的功能，你可能需要手动修改 SQL 文件
- 迁移大型数据库可能需要较长时间，请耐心等待
