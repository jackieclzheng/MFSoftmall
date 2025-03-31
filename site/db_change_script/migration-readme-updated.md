# MySQL 5.7 (MAMP Pro) 到 MySQL 8.0 迁移指南（加强版）

这个目录包含了从 MAMP Pro 的 MySQL 5.7 数据库迁移到 MySQL 8.0 的加强版脚本。

## 前提条件

1. Docker Desktop for Mac 已安装并运行
2. MySQL 8.0 已安装并可运行
3. 管理员权限 (sudo)

## 文件说明

- `advanced-mysql-migration.sh`: 加强版从 MAMP Pro 导出数据库的脚本
- `mysql8-import-script.sh`: 将导出的数据导入到 MySQL 8.0 的脚本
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
   chmod +x advanced-mysql-migration.sh
   ```

4. 运行导出脚本:
   ```
   sudo ./advanced-mysql-migration.sh
   ```

这个加强版脚本会:
- 创建临时数据目录 `/Users/jackiezheng/mamppro_temp`
- 复制 MAMP Pro 数据库文件到临时目录
- 启动一个干净的 MySQL 5.7 Docker 容器
- 创建数据库并分析表结构
- 将表数据导入到 Docker 容器
- 导出完整的 SQL 转储文件
- 清理临时文件和 Docker 容器

### 步骤 2: 导入数据

1. 给导入脚本添加执行权限:
   ```
   chmod +x mysql8-import-script.sh
   ```

2. 运行导入脚本:
   ```
   ./mysql8-import-script.sh
   ```

3. 按提示输入 MySQL 8.0 的 root 密码

导入脚本会:
- 检查 MySQL 8.0 服务是否运行
- 处理 MySQL 5.7 和 8.0 之间的兼容性问题
- 创建新数据库
- 导入数据
- 验证导入是否成功

## 故障排除

### Docker 相关问题

- 确保 Docker Desktop 正在运行
- 确保 Docker 已被授权访问临时目录
- 检查 Docker 日志: `docker logs mysql57_migration`

### MySQL 权限问题

- 确保使用 `sudo` 运行导出脚本
- 检查临时目录权限

### 导入错误

- 查看错误日志: `cat logs/import_yyyymmdd.log`
- 检查 SQL 文件有效性: `less mamppro_dump.sql`
- 如果遇到兼容性错误，脚本会尝试使用 `--force` 选项导入

## 工作原理

该加强版迁移方法避免直接挂载 MAMP Pro 数据目录到 Docker 容器，而是:

1. 将 MAMP 数据库文件复制到用户目录下的临时位置
2. 使用 Docker 创建干净的 MySQL 5.7 实例
3. 将表文件导入到 Docker 容器中
4. 导出 SQL 转储文件
5. 处理 MySQL 5.7 和 8.0 之间的兼容性问题
6. 将修复后的 SQL 导入到 MySQL 8.0

这种方法更可靠，避免了权限和路径问题，并增加了兼容性处理功能。

## 注意事项

- 迁移大型数据库可能需要较长时间，请耐心等待
- 如果导入失败，检查日志文件以获取详细错误信息
- 可能会有一些兼容性警告，但大多数情况下不会影响实际使用
