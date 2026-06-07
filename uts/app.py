from flask import Flask
import requests
import os

app = Flask(__name__)

@app.route("/")
def home():

    username = os.getenv("GITHUB_USER", "octocat")

    url = f"https://api.github.com/users/{username}"

    response = requests.get(url)

    if response.status_code == 200:

        data = response.json()

        return f"""
        <h2>Data GitHub User</h2>
        Username: {data['login']}<br>
        Nama: {data.get('name')}<br>
        Public Repo: {data['public_repos']}
        """

    return "Gagal ambil data"