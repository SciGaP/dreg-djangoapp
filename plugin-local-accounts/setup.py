import setuptools

setuptools.setup(
    name="plugin-local-accounts",
    version="1.0.0",
    description="Accounts and groups in the portal's own database, without Keycloak",
    packages=setuptools.find_packages(),
    python_requires=">=3.10",
)
