# 项目规则 - 文件操作规范

## 文件修改规则

### 1. 文件编辑和创建
- **所有文件修改操作必须使用 sudo 命令**
- **密码**: Kmust_173996
- **格式**: echo "Kmust_173996" | sudo -S [command]

### 2. 文件创建示例
```bash
echo "Kmust_173996" | sudo -S tee filename.txt > /dev/null << "EOF"
文件内容
EOF
```

### 3. 文件编辑示例
```bash
echo "Kmust_173996" | sudo -S sed -i "s/old_string/new_string/g" filename.txt
```

### 4. 文件删除示例
```bash
echo "Kmust_173996" | sudo -S rm filename.txt
```

### 5. 目录操作示例
```bash
# 创建目录
echo "Kmust_173996" | sudo -S mkdir -p /path/to/directory

# 修改权限
echo "Kmust_173996" | sudo -S chmod 644 filename.txt
```

## 工具使用规范

### 1. 使用 write 工具时
- 必须使用 sudo 命令包装
- 确保文件权限正确设置

### 2. 使用 search_replace 工具时
- 如果遇到权限问题，使用 sudo 命令
- 确保文件可写权限

### 3. 使用 run_terminal_cmd 工具时
- 所有文件操作命令前加 sudo
- 使用密码: Kmust_173996

## 安全注意事项

### 1. 密码安全
- 密码仅在项目内部使用
- 不要将密码硬编码到文件中
- 使用环境变量或配置文件存储敏感信息

### 2. 权限管理
- 确保文件权限设置合理
- 避免使用过高的权限
- 定期检查文件权限设置

### 3. 备份策略
- 重要文件修改前先备份
- 使用版本控制系统跟踪更改
- 定期创建系统快照

## 实施指南

### 1. 开发环境设置
```bash
# 设置环境变量（可选）
export PROJECT_PASSWORD="Kmust_173996"
export SUDO_PREFIX="echo \"$PROJECT_PASSWORD\" | sudo -S"
```

### 2. 常用命令模板
```bash
# 文件创建
$SUDO_PREFIX tee filename.txt > /dev/null << "EOF"
内容
EOF

# 文件编辑
$SUDO_PREFIX sed -i "s/old/new/g" filename.txt

# 文件删除
$SUDO_PREFIX rm filename.txt

# 权限设置
$SUDO_PREFIX chmod 644 filename.txt
```

### 3. 错误处理
- 如果 sudo 命令失败，检查密码是否正确
- 确保用户有 sudo 权限
- 检查文件路径是否存在

## 合规性检查

### 1. 代码审查清单
- [ ] 所有文件操作使用了 sudo 命令
- [ ] 密码使用正确
- [ ] 文件权限设置合理
- [ ] 没有硬编码敏感信息

### 2. 自动化检查
```bash
# 检查文件权限
find /path/to/project -type f -not -perm 644 -exec ls -l {} \;

# 检查 sudo 使用情况
grep -r "sudo" /path/to/project --include="*.sh" --include="*.md"
```

## 更新日志

### 版本 1.0 (2025-01-30)
- 初始版本
- 定义基本文件操作规范
- 设置密码和安全要求
- 建立权限管理规则

---

**注意**: 此规则适用于当前项目环境，请根据实际需求调整密码和权限设置。
