import { Head, Link } from '@inertiajs/react';
import { ArrowUpRight, BookOpen, Car } from 'lucide-react';
import type { BlogPost } from './blog';
import './culture.css';
import PublicHeader from './public-header';
import type { Paginated } from './types';
import { Badge, Empty, Pager } from './ui';
import './workspace.css';
export function FeatureCards({ features }: { features: BlogPost[] }) {
    return features.length ? (
        <div className="cv-feature-grid">
            {features.map((car, index) => (
                <Link className="cv-feature-card" href={`/blog/${car.slug}`} key={car.id}>
                    <div className="cv-feature-visual">
                        {car.featured_image_url ? (
                            <img src={car.featured_image_url} alt={car.featured_image_alt || ''} loading="lazy" />
                        ) : (
                            <Car size={60} />
                        )}
                        {(car.feature_engine || car.feature_transmission) && (
                            <div className="cv-feature-image-specs">
                                {car.feature_engine && <Badge>{car.feature_engine}</Badge>}
                                {car.feature_transmission && <Badge>{car.feature_transmission}</Badge>}
                            </div>
                        )}
                        <span className="cv-feature-number">{String(index + 1).padStart(2, '0')}</span>
                        <span className="cv-feature-arrow">
                            <ArrowUpRight size={20} />
                        </span>
                    </div>
                    <div className="cv-feature-copy">
                        <p>
                            {car.feature_location || 'CARVERSE FEATURES'} {car.feature_year && ` / ${car.feature_year}`}
                        </p>
                        <h3>{car.title}</h3>
                        <span>{car.feature_vehicle}</span>
                        <p className="cv-feature-excerpt">{car.excerpt}</p>
                        <div className="cv-feature-spec-line">
                            {car.feature_engine && <Badge>{car.feature_engine}</Badge>}
                            {car.feature_transmission && <Badge>{car.feature_transmission}</Badge>}
                        </div>
                    </div>
                </Link>
            ))}
        </div>
    ) : (
        <Empty>Every car has a story. Featured builds will appear here when published.</Empty>
    );
}

/** A shared editorial card rail for the homepage: vehicle builds and journal posts. */
export function SpotlightCards({ posts }: { posts: BlogPost[] }) {
    return posts.length ? (
        <div className="cv-feature-grid">
            {posts.map((post, index) => {
                const isFeature = post.is_car_feature;

                return (
                    <Link className={isFeature ? 'cv-feature-card' : 'cv-feature-card cv-story-card'} href={`/blog/${post.slug}`} key={post.id}>
                        <div className="cv-feature-visual">
                            {post.featured_image_url ? (
                                <img src={post.featured_image_url} alt={post.featured_image_alt || ''} loading="lazy" />
                            ) : isFeature ? (
                                <Car size={60} />
                            ) : (
                                <BookOpen size={42} />
                            )}
                            {isFeature && (post.feature_engine || post.feature_transmission) && (
                                <div className="cv-feature-image-specs">
                                    {post.feature_engine && <Badge>{post.feature_engine}</Badge>}
                                    {post.feature_transmission && <Badge>{post.feature_transmission}</Badge>}
                                </div>
                            )}
                            <span className="cv-feature-number">{String(index + 1).padStart(2, '0')}</span>
                            <span className="cv-feature-arrow">
                                <ArrowUpRight size={20} />
                            </span>
                            {!isFeature && <span className="cv-story-type">JOURNAL</span>}
                        </div>
                        <div className="cv-feature-copy">
                            <p>
                                {isFeature
                                    ? `${post.feature_location || 'CARVERSE FEATURES'}${post.feature_year ? ` / ${post.feature_year}` : ''}`
                                    : post.category}
                            </p>
                            <h3>{post.title}</h3>
                            {isFeature ? <span>{post.feature_vehicle}</span> : <span>By {post.author}</span>}
                            <p className="cv-feature-excerpt">{post.excerpt}</p>
                            {isFeature && (
                                <div className="cv-feature-spec-line">
                                    {post.feature_engine && <Badge>{post.feature_engine}</Badge>}
                                    {post.feature_transmission && <Badge>{post.feature_transmission}</Badge>}
                                </div>
                            )}
                        </div>
                    </Link>
                );
            })}
        </div>
    ) : (
        <Empty>Fresh builds and motoring stories will appear here when published.</Empty>
    );
}
export default function CarFeatures({ features, search }: { features: Paginated<BlogPost>; search: string }) {
    return (
        <div className="cv-public cv-culture">
            <Head title="Car features — builds with a story" />
            <PublicHeader />
            <main className="cv-features-main">
                <p className="cv-culture-kicker">THE MACHINES. THE PEOPLE. THE DETAILS.</p>
                <h1 className="cv-culture-page-title">
                    Built with
                    <br />
                    <em>personality.</em>
                </h1>
                <p className="cv-culture-intro">A closer look at the cars, ideas and individual touches behind the scene.</p>
                <form className="cv-search" action="/features">
                    <input aria-label="Search car features" name="q" defaultValue={search} placeholder="Search a car or build story" />
                    <button className="cv-button">Find a build</button>
                </form>
                <FeatureCards features={features.data} />
                <Pager links={features.links} />
            </main>
        </div>
    );
}
