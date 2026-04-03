<?php

declare(strict_types=1);

namespace Ethelserth\BiblionetLaravel\Facades;

use Ethelserth\Biblionet\BiblionetClient;
use Ethelserth\Biblionet\DTOs\Company;
use Ethelserth\Biblionet\DTOs\CompanyInfo;
use Ethelserth\Biblionet\DTOs\Contributor;
use Ethelserth\Biblionet\DTOs\Language;
use Ethelserth\Biblionet\DTOs\Person;
use Ethelserth\Biblionet\DTOs\Subject;
use Ethelserth\Biblionet\DTOs\Title;
use Ethelserth\Biblionet\DTOs\TitleSubject;
use Ethelserth\Biblionet\DTOs\TitleSummary;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Title getTitle(int $id)
 * @method static Title getTitleByIsbn(string $isbn)
 * @method static Title[] getTitlesByLastUpdate(string $date)
 * @method static TitleSummary[] getMonthTitles(int $year, int $month, int $page = 1, int $perPage = 50)
 * @method static Contributor[] getContributors(int $titleId)
 * @method static Company[] getTitleCompanies(int $titleId)
 * @method static TitleSubject[] getTitleSubjects(int $titleId)
 * @method static Person[] getPersons(int $personId)
 * @method static Person[] getPersonsByLastUpdate(string $date)
 * @method static CompanyInfo[] getCompany(int $companyId)
 * @method static CompanyInfo[] getCompaniesByLastUpdate(string $date)
 * @method static Subject getSubject(int $subjectId)
 * @method static Language getLanguage(int $languageId)
 *
 * @see BiblionetClient
 */
final class Biblionet extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BiblionetClient::class;
    }
}