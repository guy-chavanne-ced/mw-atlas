<?php

namespace App\EventListener;

use App\Entity\LogException;
use App\Event\ImportErrorEvent;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Console\Event\ConsoleErrorEvent;
use Symfony\Component\Mime\Email;
use Symfony\Contracts\Service\Attribute\Required;

class ExceptionListener
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public ManagerRegistry $managerRegistry;
    #[Required] public MailerService $mailerService;

    public function __construct(
        private string $appEnv,
        private string $appYear,
    ) {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        // You get the exception object from the received event
        $exception = $event->getThrowable();
        $message = sprintf(
            'My Error says: %s with code: %s',
            $exception->getMessage(),
            $exception->getCode()
        );

        // Customize your response object to display the exception details
        $response = new Response();
        $response->setContent($message);

        // HttpExceptionInterface is a special type of exception that
        // holds status code and header details
        if ($exception instanceof HttpExceptionInterface) {
            $response->setStatusCode($exception->getStatusCode());
            $response->headers->replace($exception->getHeaders());
        } else {
            $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // sends the modified response object to the event
        $event->setResponse($response);
    }

    public function onConsoleError(ConsoleErrorEvent $event): void
    {
        $this->save($event->getError());
    }

    public function onConsoleException(ConsoleErrorEvent $event): void
    {
        $this->save($event->getError());
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $this->save($event->getThrowable());
    }

    public function onImportErrorEvent(ImportErrorEvent $event)
    {
        $this->save($event->getException());
    }

    public function save($exception): void
    {
        $email = (new Email())
            ->from('noreply.middleware@competences-developpement.fr')
            ->subject('An exception occurred on HpMw' . $this->appEnv . $this->appYear)
            ->html('<p>' . $exception->getMessage() . '</p><p>' . $exception->getTraceAsString() . '</p>');

        $recipients = $this->mailerService->getEmails('exceptionEmailRecipients');

        foreach ($recipients as $recipient) {
            $email->addTo(trim($recipient));
        }

        try {
            $this->mailerService->mailer->send($email);
        } catch (\Exception) {
        }

        $exceptionLog = new LogException();
        $exceptionLog->setMessage($exception->getMessage());
        $exceptionLog->setStackTrace($exception->getTraceAsString());
        // $exceptionLog->setCreatedAt(new \DateTime());

        !$this->entityManager->isOpen() && $this->managerRegistry->resetManager();

        $this->entityManager->persist($exceptionLog);
        $this->entityManager->flush();
    }
}
