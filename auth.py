import hashlib
import hmac
import os


class UserAlreadyExistsError(Exception):
    pass


class InvalidCredentialsError(Exception):
    pass


def _hash_password(password: str, salt: bytes) -> bytes:
    return hashlib.pbkdf2_hmac("sha256", password.encode("utf-8"), salt, 100_000)


class AuthService:
    def __init__(self):
        self._users = {}

    def register(self, username: str, password: str) -> None:
        if username in self._users:
            raise UserAlreadyExistsError(f"user '{username}' already exists")
        salt = os.urandom(16)
        self._users[username] = (salt, _hash_password(password, salt))

    def authenticate(self, username: str, password: str) -> bool:
        record = self._users.get(username)
        if record is None:
            raise InvalidCredentialsError("unknown user")
        salt, stored_hash = record
        if not hmac.compare_digest(_hash_password(password, salt), stored_hash):
            raise InvalidCredentialsError("incorrect password")
        return True
