#!/bin/bash
# Push Platform to GitHub

echo "📦 Pushing to GitHub"
echo "=================="

# Helper script - run these commands manually:

# ===== BACKEND =====
echo ""
echo "1️⃣ Backend - Create GitHub repo and push:"
echo "   cd /Users/ashnam/Documents/opencode"
echo "   gh repo create platform-api --public --source=. --push"
echo ""
echo "   OR if gh not installed:"
echo "   1. Go to https://github.com/new"
echo "   2. Name: platform-api"
echo "   3. Copy these commands:"
echo '      git remote add origin https://github.com/YOUR_USER/platform-api.git'
echo '      git push -u origin main'

# ===== MOBILE =====
echo ""
echo "2️⃣ Mobile - Create GitHub repo and push:"
echo "   cd /Users/ashnam/Documents/PlatformApp"
echo "   gh repo create platform-mobile --source=. --push"
echo ""
echo "   OR if gh not installed:"
echo "   1. Go to https://github.com/new"
echo "   2. Name: platform-mobile"
echo "   3. Copy commands from GitHub"

echo ""
echo "✅ After push, go to Vercel.com to deploy backend"
echo "✅ After push, use Xcode to build iOS or Gradle for Android"