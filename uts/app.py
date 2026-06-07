import os
import requests

# ambil username dari env
username = os.getenv("GITHUB_USER", "octocat")

url = f"https://api.github.com/users/{username}"

response = requests.get(url)

if response.status_code == 200:
    data = response.json()
    print("=== DATA GITHUB USER ===")
    print("Username :", data["login"])
    print("Nama     :", data.get("name"))
    print("Public Repo :", data["public_repos"])
else:
    print("Gagal ambil data")