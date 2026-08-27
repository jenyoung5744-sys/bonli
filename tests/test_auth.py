import pytest

from auth import AuthService, InvalidCredentialsError, UserAlreadyExistsError


@pytest.fixture
def auth_service():
    return AuthService()


def test_register_and_authenticate(auth_service):
    auth_service.register("alice", "correct-horse")
    assert auth_service.authenticate("alice", "correct-horse") is True


def test_register_duplicate_user_raises(auth_service):
    auth_service.register("alice", "correct-horse")
    with pytest.raises(UserAlreadyExistsError):
        auth_service.register("alice", "another-password")


def test_authenticate_wrong_password_raises(auth_service):
    auth_service.register("alice", "correct-horse")
    with pytest.raises(InvalidCredentialsError):
        auth_service.authenticate("alice", "wrong-password")


def test_authenticate_unknown_user_raises(auth_service):
    with pytest.raises(InvalidCredentialsError):
        auth_service.authenticate("bob", "whatever")
