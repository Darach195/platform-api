#!/bin/bash
# Deploy to Vercel - Quick Setup Guide

echo "🚀 Deploying Platform to Vercel"
echo "=========================="

# Step 1: Create Git repo
echo "📦 Step 1: Creating Git repository..."
git init
git add .
git commit -m "Initial Platform commit"

# Step 2: Create GitHub repo (do this manually)
echo ""
echo "📝 Step 2: Create GitHub repository"
echo "   Go to: https://github.com/new"
echo "   Name: platform-backend"

# Step 3: Push to GitHub
echo ""
echo "⬆️  Step 3: Push to GitHub"
echo '   git remote add origin https://github.com/YOUR_USERNAME/platform-backend.git'
echo '   git push -u origin main'

# Step 4: Deploy to Vercel
echo ""
echo "🌐 Step 4: Deploy to Vercel"
echo "   Go to: https://vercel.com/new"
echo "   Import your GitHub repo"

# Vercel will auto-detect Laravel from vercel.json
echo ""
echo "✅ Done!"
echo ""
echo "After deployment:"
echo "   1. Go to Vercel Dashboard → Settings → Environment Variables"
echo "   2. Add your .env variables:"
echo "      - DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD"
echo "      - STRIPE_SECRET, STRIPE_KEY"
echo "      - AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_BUCKET"
echo "      - MUX_API_KEY"
echo "   3. Redeploy"